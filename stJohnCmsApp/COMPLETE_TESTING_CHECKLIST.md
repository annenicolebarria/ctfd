# Complete Testing Checklist - All Features

## ⚠️ IMPORTANT: Run SQL Migration First!

**Before testing anything, run this SQL in phpMyAdmin:**

```sql
ALTER TABLE lot_types 
ADD COLUMN IF NOT EXISTS paymentMonths INT DEFAULT 50 COMMENT 'Number of months to pay the lot (default 50 months)';

UPDATE lot_types SET paymentMonths = 50 WHERE paymentMonths IS NULL;
```

**Location:** `http://localhost/phpmyadmin` → Select database `cmsdb` → SQL tab

---

## ✅ TESTING CHECKLIST

### 1. Interest Calculation (24% Annual = 2% Monthly)

**Test Location:** `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminAccountsReceivable/adminAccountsReceivable.php`

**Test Steps:**
1. Login as Admin
2. Go to Accounts Receivable page
3. Look for a reservation that:
   - Has remaining balance (not fully paid)
   - Is past the payment months (e.g., 53 months if payment months = 50)
4. Check the "Penalty" column
5. **Expected Calculation:**
   - Remaining Balance: e.g., ₱50,000
   - Months Late: 3 months (53 - 50 = 3)
   - Monthly Interest: 24% ÷ 12 = 2% = 0.02
   - Interest = ₱50,000 × 0.02 × 3 = ₱3,000
   - Total Due = ₱50,000 + ₱3,000 = ₱53,000

**Also Test on Client Side:**
- `http://localhost/stJohnCmsApp/cmsApp/frontend/client/payment/payment.php`
- Check "Payment Summary" - interest should calculate correctly

**✅ Pass Criteria:**
- [ ] Interest calculates as: Remaining Balance × 0.02 × Months Late
- [ ] Shows correctly in Accounts Receivable table
- [ ] Shows correctly in client Payment Summary

---

### 2. Adjustable Payment Timeframe (Payment Months)

**Test Location A - Lot Types Management:**
- `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminLotTypes/adminLotTypes.php`

**Test Steps:**
1. Login as Admin
2. Go to Lot Types Management
3. Check table - should see "Payment Months" column
4. Click "Edit" on any lot type (e.g., Regular Lot)
5. **Expected:**
   - Modal opens with "Payment Months" field
   - Should show default value (e.g., 50)
6. Change Payment Months to 30
7. Click "Save Changes"
8. Check table - Payment Months should now show 30

**Test Location B - Walk-in Reservation:**
- `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminCemeteryMap/adminCemeteryMap.php`

**Test Steps:**
1. Click "Walk-in Reservation" button
2. In the "Type" dropdown, check if it shows:
   - Format: `"Regular Lot - ₱50,000 - ₱1,000/month (30 months)"`
   - Should match the payment months you set (e.g., 30 months)
3. Select a lot type
4. **Expected Display:**
   - Below dropdown: "Payable within 30 months. Interest (24% annual) applies after this period."
   - In Payment Portal: "Minimum: ₱1,000.00 (monthly payment) | Payment Period: 30 months | Total: ₱50,000.00"

**✅ Pass Criteria:**
- [ ] Payment Months column visible in Lot Types table
- [ ] Can edit Payment Months (e.g., change 50 to 30)
- [ ] Payment Months updates in table after saving
- [ ] Walk-in reservation dropdown shows correct payment months
- [ ] Info displays correctly when lot type is selected

---

### 3. Password Visibility Toggle - Walk-in Account Creation

**Test Location:**
- `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminCemeteryMap/adminCemeteryMap.php`

**Test Steps:**
1. Click "Walk-in Reservation" button
2. Select "Create New Account" tab (not "Select Existing Client")
3. Scroll to "Initial Password" field
4. **Test Eye Icon (👁️):**
   - Type a password (e.g., "test123")
   - Password should show as dots: •••••••
   - Click the eye icon button (👁️) next to password field
   - **Expected:** Password should show as text: "test123"
   - Eye icon should change to eye-slash (👁️‍🗨️)
   - Click again - password should hide again (•••••••)
   - Eye icon should change back to eye (👁️)

5. **Test Confirm Password Eye Icon:**
   - Type in "Confirm Password" field
   - Click eye icon next to confirm password field
   - Should toggle visibility same as above

**✅ Pass Criteria:**
- [ ] Eye icon button exists next to "Initial Password" field
- [ ] Clicking eye icon shows password as text
- [ ] Eye icon changes to eye-slash when password is visible
- [ ] Clicking again hides password
- [ ] Eye icon changes back to eye when password is hidden
- [ ] Same functionality works for "Confirm Password" field

---

### 4. Password Column + Eye Icon - User Management

**Test Location:**
- `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminUserManagement/adminUserManagement.php`

**Test A - Password Column in Table:**
1. Login as Admin
2. Go to User Management
3. Check the table
4. **Expected:**
   - After "Email" column, there should be a "Password" column
   - Should show "🔒 Hidden" for all users (since passwords are hashed)

**Test B - Create New User (Eye Icons):**
1. Click "+ Add New User" button
2. Fill in user details
3. **Test "Initial Password" field:**
   - Type a password (e.g., "newpass123")
   - Click eye icon (👁️) next to password field
   - Password should show/hide correctly
4. **Test "Confirm Password" field:**
   - Type password
   - Click eye icon
   - Should toggle visibility correctly

**Test C - Change Password (Eye Icons):**
1. In User Management table, find any user
2. Click the key icon (🔑) button
3. "Admin Password Update" modal opens
4. **Test "New Password" field:**
   - Type a password
   - Click eye icon next to "New Password" field
   - Should show/hide password correctly
5. **Test "Confirm New Password" field:**
   - Type password
   - Click eye icon
   - Should toggle visibility correctly

**✅ Pass Criteria:**
- [ ] Password column exists in User Management table (after Email)
- [ ] Shows "🔒 Hidden" for all users
- [ ] Eye icon works in "Add New User" modal (Initial Password)
- [ ] Eye icon works in "Add New User" modal (Confirm Password)
- [ ] Eye icon works in "Change Password" modal (New Password)
- [ ] Eye icon works in "Change Password" modal (Confirm New Password)

---

### 5. Combine Accounts Receivable with Payment History

**Test Location:**
- `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminAccountsReceivable/adminAccountsReceivable.php`

**Test A - Check Tabs Exist:**
1. Login as Admin
2. Go to Accounts Receivable page
3. **Expected:**
   - Should see 2 tabs at the top:
     - "📄 Accounts Receivable" tab (active by default)
     - "📜 Payment History" tab

**Test B - Accounts Receivable Tab:**
1. Stay on "Accounts Receivable" tab (should be default)
2. Should see:
   - Summary cards (Total Outstanding, Total Overdue, etc.)
   - Outstanding Accounts table
   - Search and filters
3. Click eye icon (👁️) on any row
4. Should open modal with detailed information

**Test C - Payment History Tab:**
1. Click "Payment History" tab
2. **Expected:**
   - Should see a table with columns:
     - Date
     - Client Name
     - Reservation ID
     - Reference Number
     - Amount (₱)
     - Payment Method
     - Status
     - Actions
3. Check if payments are loaded

**Test D - Accept Payment (Green Check Button):**
1. In Payment History tab, find a payment with status "Pending"
2. Should see a green check button (✅) in Actions column
3. Click the green check button
4. **Expected:**
   - Confirmation dialog: "Are you sure you want to ACCEPT/CONFIRM this payment?..."
   - Click "OK"
   - Should show success message: "✅ Payment accepted successfully!"
   - Payment status should change to "Confirmed"
   - Green check button should disappear (since it's no longer Pending)

**Test E - Void Payment (Red Ban Button):**
1. In Payment History tab, find a payment that is NOT "Void" or "Rejected"
2. Should see a red ban button (🚫) in Actions column
3. Click the red ban button
4. **Expected:**
   - Warning dialog: "⚠️ WARNING: Are you sure you want to VOID this payment?..."
   - Click "OK"
   - Should show success message: "✅ Payment voided successfully!"
   - Payment status should change to "Void"
   - Red ban button should disappear (since it's now Void)

**✅ Pass Criteria:**
- [ ] Two tabs exist: "Accounts Receivable" and "Payment History"
- [ ] Accounts Receivable tab shows outstanding accounts correctly
- [ ] Payment History tab loads and displays all payments
- [ ] Green check button (✅) appears for Pending payments
- [ ] Clicking Accept shows confirmation dialog
- [ ] Payment status changes to "Confirmed" after accepting
- [ ] Red ban button (🚫) appears for non-Void payments
- [ ] Clicking Void shows warning confirmation dialog
- [ ] Payment status changes to "Void" after voiding
- [ ] Accept/Void buttons disappear after status change

---

### 6. Issued Contract Column in Lot History

**Test Location:**
- `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminReservation/adminReservation.php`

**Test Steps:**
1. Login as Admin or Secretary
2. Go to Reservation Management (Lot Reservation Management)
3. Check the table headers
4. **Expected Column Order:**
   - Client Name
   - Address
   - Contact
   - Client ID (with eye icon button)
   - **Issued Contract** ← NEW COLUMN (should be here)
   - Reservation Date
   - Area
   - Block
   - Row
   - Lot
   - Lot Type
   - Depth
   - Amount
   - Status
   - Submitted On
   - Updated On
   - Actions

5. **Test Contract Button:**
   - In the "Issued Contract" column, each row should have a blue button with contract icon (📄)
   - Click the contract button
   - **Expected:** Should open contract PDF in a new tab
   - PDF should contain:
     - Client name
     - Lot details
     - Reservation information

6. **Verify Address Column:**
   - Check "Address" column values
   - Should show "On Process" (not changed to actual addresses)

**✅ Pass Criteria:**
- [ ] "Issued Contract" column exists (after Client ID column)
- [ ] Contract button (📄) appears for each reservation
- [ ] Clicking contract button opens PDF in new tab
- [ ] PDF contains correct reservation details
- [ ] Address column still shows "On Process" (not changed)

---

## 🐛 Common Issues & Solutions

### Issue: Eye icon not working in Walk-in Reservation
**Solution:**
- Check browser console (F12) for JavaScript errors
- Verify `togglePasswordVisibility` function exists in browser console: type `window.togglePasswordVisibility` - should show function
- Clear browser cache (Ctrl+Shift+Delete)
- Hard refresh page (Ctrl+F5)

### Issue: Payment Months not showing in Walk-in Reservation
**Solution:**
- Verify SQL migration was run
- Check `lot_types` table in database - should have `paymentMonths` column
- Refresh page
- Check browser console for API errors when loading lot types

### Issue: Payment History tab not loading
**Solution:**
- Check browser console (F12) for API errors
- Verify `getPaymentHistory.php` API is accessible
- Check network tab to see if API request is successful
- Verify user has Admin or Secretary role

### Issue: Contract PDF not opening
**Solution:**
- Verify `contract_pdf.php` exists in `cms.api` folder
- Check browser console for errors
- Verify `reservationId` is passed correctly in URL
- Check if reservation has all required data

### Issue: Interest calculation incorrect
**Solution:**
- Verify `paymentMonths` column exists in `lot_types` table
- Check `getAccountsReceivable.php` - should use `paymentMonths` from lot type
- Verify interest formula: Remaining Balance × 0.02 × Months Late
- Check browser console for calculation errors

---

## 📊 Quick Test Summary

**Must Test All 6 Features:**

1. ✅ **Interest Calculation** - Accounts Receivable page
2. ✅ **Payment Months** - Lot Types Management + Walk-in Reservation
3. ✅ **Password Toggle (Walk-in)** - Walk-in Reservation → Create New Account
4. ✅ **Password Column + Toggle (User Mgmt)** - User Management page
5. ✅ **Combined AR + Payment History** - Accounts Receivable page (2 tabs)
6. ✅ **Issued Contract Column** - Reservation Management page

---

## 🔍 Browser Console Check

**Always check browser console (F12) for errors:**

1. Open browser Developer Tools (Press F12)
2. Go to "Console" tab
3. Look for any red error messages
4. Common errors to watch for:
   - `Uncaught ReferenceError: togglePasswordVisibility is not defined`
   - `Failed to fetch` (API errors)
   - `404 Not Found` (missing files)
   - `500 Internal Server Error` (PHP errors)

---

## ✅ Final Verification

After testing all features, verify:
- [ ] All 6 requirements working
- [ ] No JavaScript errors in console
- [ ] No PHP errors in console
- [ ] All buttons/links working
- [ ] All modals opening correctly
- [ ] All confirmations showing
- [ ] All data displaying correctly

---

## 📝 Test Results Template

Use this to track your testing:

```
Feature 1 - Interest Calculation: [ ] PASS [ ] FAIL
Feature 2 - Payment Months: [ ] PASS [ ] FAIL
Feature 3 - Password Toggle (Walk-in): [ ] PASS [ ] FAIL
Feature 4 - Password Column (User Mgmt): [ ] PASS [ ] FAIL
Feature 5 - Combined AR + Payment History: [ ] PASS [ ] FAIL
Feature 6 - Issued Contract Column: [ ] PASS [ ] FAIL

Issues Found:
1. 
2. 
3. 
```

---

**Need Help?**
- Check browser console for errors
- Verify database structure matches expected schema
- Check PHP error logs: `xampp/php/logs/php_error_log`
- Clear browser cache and try again

