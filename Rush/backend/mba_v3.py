import pandas as pd
from mlxtend.frequent_patterns import apriori, association_rules
from mlxtend.preprocessing import TransactionEncoder
import os
import django
from pathlib import Path

# ------------------------
# Django setup
# ------------------------
os.environ.setdefault("DJANGO_SETTINGS_MODULE", "myproject.settings")
django.setup()

from yourapp.models import AssociationRule  # replace 'yourapp' with your app name

# =========================
# Paths & basic settings
# =========================
INPUT_XLSX  = "SingSing_categories.xlsx"   # must contain: CUST_INVNO, Category (or Sub-category)
OUTPUT_SQL = "mba_rules.sql"               # optional SQL export

ITEM_COL = "Sub-category"      # change to "Sub-category" if desired
RARE_MIN_COUNT = 1000          # minimal rarity filter
MAX_LEN = 3                    # maximum total items in a rule

# ---------- helpers ----------
def dedupe_list(xs):
    return sorted(set(x for x in xs if pd.notna(x) and str(x).strip()))

def prep_itemsets_pretty(F, max_len=3):
    if F.empty: return F
    F = F.copy()
    if "len" not in F.columns:
        F["len"] = F["itemsets"].apply(len)
    F = F[F["len"] <= max_len]
    if not F.empty:
        F["itemsets"] = F["itemsets"].apply(lambda s: ", ".join(sorted(list(s))))
    return F

def mine_itemsets(X, miner, min_sup):
    return miner(X, min_support=min_sup, use_colnames=True)

def rules_no_filters_from(F, N, max_len=3):
    if F.empty:
        return pd.DataFrame()
    if "len" not in F.columns:
        F = F.copy(); F["len"] = F["itemsets"].apply(len)
    F2 = F[F["len"] <= max_len]
    if F2.empty:
        return pd.DataFrame()
    R = association_rules(F2, metric="confidence", min_threshold=0.0)
    if R.empty:
        return R
    R = R[
        R["antecedents"].apply(len).between(1, MAX_LEN-1) &
        R["consequents"].apply(len).eq(1) &
        (R["antecedents"].apply(len) + R["consequents"].apply(len) <= MAX_LEN)
    ].copy()
    if R.empty:
        return R
    R["support_count"] = (R["support"] * N).round().astype(int)
    R["lev_count"] = ((R["support"] - R["antecedent support"]*R["consequent support"]) * N).round().astype(int)
    for c in ["antecedents","consequents"]:
        R[c] = R[c].apply(lambda s: ", ".join(sorted(list(s))))
    cols = ["antecedents","consequents","support","confidence","lift","leverage","conviction",
            "antecedent support","consequent support","support_count","lev_count"]
    return R[[c for c in cols if c in R.columns]]

# =========================
# Load & preprocess
# =========================
df = pd.read_excel(INPUT_XLSX, dtype={"CUST_INVNO": str})
req = {"CUST_INVNO", ITEM_COL}
missing = req - set(df.columns)
if missing:
    raise ValueError(f"Missing required columns: {missing}")

df = df.dropna(subset=["CUST_INVNO", ITEM_COL]).copy()
vc = df[ITEM_COL].value_counts()
keep = vc[vc >= RARE_MIN_COUNT].index
df = df[df[ITEM_COL].isin(keep)].copy()
if df.empty:
    raise ValueError("Everything was filtered by RARE_MIN_COUNT. Lower it (e.g., 2).")

transactions = df.groupby("CUST_INVNO")[ITEM_COL].apply(dedupe_list).tolist()
transactions = [t for t in transactions if len(t) >= 2]
N = len(transactions)
if N == 0:
    raise ValueError("No baskets with ≥2 items after filtering. Loosen rarity filter.")

te = TransactionEncoder()
X = pd.DataFrame(te.fit(transactions).transform(transactions), columns=te.columns_)

# diagnostics
avg_items = sum(map(len, transactions))/max(1, N)
item_supports = X.mean().sort_values(ascending=False)
top_support = float(item_supports.iloc[0]) if len(item_supports) else 0.0

# min support auto-tune
auto_min_sup = 0.06
MIN_SUP_USED = auto_min_sup

print("=== MBA Parameters Used ===")
print(f"ITEM_COL           : {ITEM_COL}")
print(f"RARE_MIN_COUNT     : {RARE_MIN_COUNT}")
print(f"MAX_LEN            : {MAX_LEN}")
print(f"n_baskets          : {N}")
print(f"n_items (after OHE): {X.shape[1]}")
print(f"avg_items/basket   : {avg_items:.2f}")
print(f"top_item_support   : {top_support:.4f}")
print(f"min_support_used   : {MIN_SUP_USED:.4f}")
print("===========================")

# ------------------------
# Apriori mining
# ------------------------
F_ap_all = mine_itemsets(X, apriori, MIN_SUP_USED)
F_ap_pretty = prep_itemsets_pretty(F_ap_all, MAX_LEN)
R_ap = rules_no_filters_from(F_ap_all, N, MAX_LEN)

# ------------------------
# Save rules to Django DB
# ------------------------
ap_rules = R_ap.to_dict(orient="records")
count = 0
for r in ap_rules:
    rule = AssociationRule(
        algorithm='apriori',
        antecedents=r['antecedents'],
        consequents=r['consequents'],
        support=float(r['support']),
        confidence=float(r['confidence']),
        lift=float(r['lift']),
        leverage=float(r.get('leverage', 0)),
        conviction=float(r.get('conviction', 0)),
        ante_support=float(r.get('antecedent support', 0)),
        cons_support=float(r.get('consequent support', 0)),
        support_count=int(r.get('support_count',0)),
        lev_count=int(r.get('lev_count',0)),
        lhs_len=r['antecedents'].count(',')+1,
        rhs_len=r['consequents'].count(',')+1,
        rule_len=(r['antecedents'].count(',')+1) + (r['consequents'].count(',')+1)
    )
    rule.save()
    count += 1

print(f"✅ Imported {count} rules directly into the database.")

# ------------------------
# Optional: SQL export
# ------------------------
def _sql_escape(s: str) -> str:
    return s.replace("\\", "\\\\").replace("'", "\\'")

def _mk_values_rows(records, algo):
    rows = []
    for r in records:
        row = (
            f"('{algo}','{_sql_escape(r['antecedents'])}','{_sql_escape(r['consequents'])}',"
            f"{r['support']:.10f},{r['confidence']:.10f},{r['lift']:.10f},"
            f"{r.get('leverage',0):.10f},{r.get('conviction',0):.10f},"
            f"{r.get('antecedent support',0):.10f},{r.get('consequent support',0):.10f},"
            f"{r.get('support_count',0)},{r.get('lev_count',0)},"
            f"{r['antecedents'].count(',')+1},{r['consequents'].count(',')+1},"
            f"{(r['antecedents'].count(',')+1)+(r['consequents'].count(',')+1)})"
        )
        rows.append(row)
    return rows

ap_rows = _mk_values_rows(ap_rules, "apriori")
SQL_PATH = Path(OUTPUT_SQL)
SQL_PATH.parent.mkdir(parents=True, exist_ok=True)

DDL = """CREATE TABLE IF NOT EXISTS `association_rules` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `algorithm` ENUM('apriori','fpgrowth') NOT NULL,
  `antecedents` TEXT NOT NULL,
  `consequents` TEXT NOT NULL,
  `support` DOUBLE NOT NULL,
  `confidence` DOUBLE NOT NULL,
  `lift` DOUBLE NOT NULL,
  `leverage` DOUBLE NULL,
  `conviction` DOUBLE NULL,
  `ante_support` DOUBLE NULL,
  `cons_support` DOUBLE NULL,
  `support_count` INT NULL,
  `lev_count` INT NULL,
  `lhs_len` TINYINT NULL,
  `rhs_len` TINYINT NULL,
  `rule_len` TINYINT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"""

with SQL_PATH.open("w", encoding="utf-8") as f:
    f.write(DDL + "\n")
    if ap_rows:
        f.write("INSERT INTO `association_rules` (algorithm, antecedents, consequents, support, confidence, lift, leverage, conviction, ante_support, cons_support, support_count, lev_count, lhs_len, rhs_len, rule_len) VALUES\n")
        f.write(",\n".join(ap_rows) + ";\n")

print("✅ SQL export written to:", SQL_PATH.resolve())
