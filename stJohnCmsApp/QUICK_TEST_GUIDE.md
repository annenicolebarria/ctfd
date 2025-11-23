# Quick Test Guide - 5 Minutes Check

## Step 1: Run SQL Migration (30 seconds)
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select database: `cmsdb`
3. Go to SQL tab
4. Copy/paste and run:
```sql
ALTER TABLE lot_types 
ADD COLUMN IF NOT EXISTS paymentMonths INT DEFAULT 50;
UPDATE lot_types SET paymentMonths = 50 WHERE paymentMonths IS NULL;
```

---

## Step 2: Quick Feature Checks (5 minutes)

### ✅ Check 1: Payment Months (30 seconds)
- Go to: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminLotTypes/adminLotTypes.php`
- See "Payment Months" column? ✓
- Edit a lot type → See "Payment Months" field? ✓

### ✅ Check 2: Password Eye Icons (30 seconds)
- Go to: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminCemeteryMap/adminCemeteryMap.php`
- Click "Walk-in Reservation" → "Create New Account"
- Type password → Click eye icon → Password shows? ✓
- Go to: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminUserManagement/adminUserManagement.php`
- See "Password" column? ✓
- Click "+ Add New User" → Eye icons work? ✓

### ✅ Check 3: Combined Accounts Receivable (30 seconds)
- Go to: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminAccountsReceivable/adminAccountsReceivable.php`
- See 2 tabs? ("Accounts Receivable" and "Payment History") ✓
- Click "Payment History" tab → See payments table? ✓
- See Accept (✓) and Void (🚫) buttons? ✓

### ✅ Check 4: Issued Contract Column (30 seconds)
- Go to: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminReservation/adminReservation.php`
- See "Issued Contract" column after "Client ID"? ✓
- Click contract button (📄) → PDF opens? ✓

### ✅ Check 5: Interest Calculation (1 minute)
- Go to: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminAccountsReceivable/adminAccountsReceivable.php`
- Find reservation with remaining balance past payment months
- Check "Penalty" column → Interest calculated? ✓
- Formula: Remaining Balance × 0.02 × Months Late ✓

---

## ✅ All Good?
If all 5 checks pass → **Everything is working!** ✅

## ❌ Issues?
Check `COMPLETE_TESTING_CHECKLIST.md` for detailed troubleshooting.

