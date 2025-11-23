# 🚀 Madaling Testing Guide - 5 Minutes Lang!

## Step 1: SQL Migration (30 seconds)
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select database: `cmsdb`
3. SQL tab → Copy/paste:
```sql
ALTER TABLE lot_types 
ADD COLUMN IF NOT EXISTS paymentMonths INT DEFAULT 50;
UPDATE lot_types SET paymentMonths = 50 WHERE paymentMonths IS NULL;
```
4. Click "Go" ✅

---

## Step 2: Quick Feature Checks (5 minutes)

### ✅ Check 1: Payment Months (30 seconds)
- URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminLotTypes/adminLotTypes.php`
- **Tanong:** May "Payment Months" column ba? ✓
- **Tanong:** Pag nag-edit, may "Payment Months" field ba? ✓

### ✅ Check 2: Password Eye Icons (30 seconds)
- URL 1: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminCemeteryMap/adminCemeteryMap.php`
  - Click "Walk-in Reservation" → "Create New Account"
  - Type password → Click eye icon → Nakikita ba ang password? ✓

- URL 2: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminUserManagement/adminUserManagement.php`
  - **Tanong:** May "Password" column ba? ✓
  - Click "+ Add New User" → Eye icons gumagana ba? ✓

### ✅ Check 3: Combined Accounts Receivable (30 seconds)
- URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminAccountsReceivable/adminAccountsReceivable.php`
- **Tanong:** May 2 tabs ba? ("Accounts Receivable" at "Payment History") ✓
- Click "Payment History" tab → May payments table ba? ✓
- **Tanong:** May Accept (✓) at Void (🚫) buttons ba? ✓

### ✅ Check 4: Issued Contract Column (30 seconds)
- URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminReservation/adminReservation.php`
- **Tanong:** May "Issued Contract" column ba (after "Client ID")? ✓
- Click contract button (📄) → Nag-o-open ba ang PDF? ✓

### ✅ Check 5: Interest Calculation (1 minute)
- URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminAccountsReceivable/adminAccountsReceivable.php`
- Hanapin reservation na may remaining balance past payment months
- **Tanong:** May calculation ba sa "Penalty" column? ✓
- **Formula check:** Remaining Balance × 0.02 × Months Late = Penalty ✓

---

## ✅ All Good?
**Kung lahat ng 5 checks ay PASS → ✅ Everything is working!**

## ❌ Issues?
**Check `STEP_BY_STEP_TESTING_GUIDE_TAGALOG.md` para sa detailed troubleshooting.**

