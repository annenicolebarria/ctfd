# Paano Baguhin ang Monthly Payment

## Method 1: Via phpMyAdmin (Easiest) ⭐

### Steps:
1. **Open phpMyAdmin**
   - http://localhost/phpmyadmin
   
2. **Select your database**
   - Click sa database name (ex: `stjohncmsapp`)

3. **Go to SQL tab**
   - Click "SQL" tab sa taas

4. **Run SQL query**
   ```sql
   -- Example: Baguhin ang Regular Lot (₱50,000) monthly payment
   UPDATE lot_types 
   SET monthlyPayment = 1500 
   WHERE lotTypeId = 1;
   
   -- Where:
   -- lotTypeId = 1 → Regular Lot (₱50,000)
   -- lotTypeId = 2 → Regular Lot (₱60,000)
   -- lotTypeId = 3 → Premium Lot (₱70,000)
   -- lotTypeId = 4 → Mausoleum Inside (₱500,000)
   -- lotTypeId = 5 → Mausoleum Roadside (₱600,000)
   -- lotTypeId = 6 → 4-Lot Package (₱300,000)
   -- lotTypeId = 7 → Exhumation (₱15,000)
   ```

5. **Click "Go" button**

✅ **Done!** Ang bagong monthly payment ay mag-a-apply lang sa **NEW reservations**.
❌ **Important:** Existing reservations ay hindi maapektuhan (naka-lock na ang original monthly payment nila).

---

## Method 2: Via SQL File

### Steps:
1. **Open the file:** `cms.api/update_lot_types_monthly_payments.sql`

2. **Edit the values:**
   ```sql
   UPDATE lot_types SET monthlyPayment = 1500 WHERE lotTypeId = 1; -- Regular Lot (₱50,000) - ₱1,500/month
   UPDATE lot_types SET monthlyPayment = 1800 WHERE lotTypeId = 2; -- Regular Lot (₱60,000) - ₱1,800/month
   -- etc...
   ```

3. **Run in phpMyAdmin:**
   - Copy-paste ang buong content ng file
   - Paste sa SQL tab sa phpMyAdmin
   - Click "Go"

---

## Method 3: Direct Database Edit

### Steps:
1. **Open phpMyAdmin**
2. **Select database** → Click `lot_types` table
3. **Click "Browse"** tab
4. **Click "Edit"** icon sa row na gusto mong baguhin
5. **Change `monthlyPayment` value**
6. **Click "Go"** button

---

## Current Monthly Payments (Reference)

| Lot Type | lotTypeId | Current Monthly Payment |
|----------|-----------|------------------------|
| Regular Lot (₱50,000) | 1 | ₱1,000/month |
| Regular Lot (₱60,000) | 2 | ₱1,200/month |
| Premium Lot (₱70,000) | 3 | ₱1,400/month |
| Mausoleum Inside (₱500,000) | 4 | ₱10,000/month |
| Mausoleum Roadside (₱600,000) | 5 | ₱12,000/month |
| 4-Lot Package (₱300,000) | 6 | ₱6,000/month |
| Exhumation (₱15,000) | 7 | ₱15,000 (one-time) |

---

## Important Reminders ⚠️

1. ✅ **New Reservations** → Gagamit ng **BAGONG** monthly payment value
2. ❌ **Existing Reservations** → **HINDI** maapektuhan (original value na nila)
3. 📝 **Always backup** database bago mag-update
4. 🔍 **Check existing reservations** kung gusto mo i-verify na hindi sila naapektuhan

---

## Example: Update Monthly Payment

**Scenario:** Gusto mong taasan ang Regular Lot (₱50,000) monthly payment mula ₱1,000 → ₱1,500

**SQL Query:**
```sql
UPDATE lot_types 
SET monthlyPayment = 1500 
WHERE lotTypeId = 1;
```

**Result:**
- ✅ New reservations ng Regular Lot (₱50,000) → **₱1,500/month**
- ❌ Old reservations → **₱1,000/month** pa rin (naka-lock)

