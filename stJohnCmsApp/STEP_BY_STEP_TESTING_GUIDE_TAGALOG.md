# 📋 Step-by-Step Testing Guide (Tagalog)

## ⚠️ IMPORTANTE: Unahin ang SQL Migration!

**Bago mag-test, i-run muna ito sa phpMyAdmin:**

1. Open: `http://localhost/phpmyadmin`
2. Piliin ang database: `cmsdb`
3. Click "SQL" tab
4. Copy/paste ito:
```sql
ALTER TABLE lot_types 
ADD COLUMN IF NOT EXISTS paymentMonths INT DEFAULT 50;
UPDATE lot_types SET paymentMonths = 50 WHERE paymentMonths IS NULL;
```
5. Click "Go" ✅

---

## ✅ TEST 1: Interest Calculation (24% Annual Interest)

### Goal:
Tingnan kung tama ang calculation ng interest kapag lumagpas na sa payment months.

### Steps:
1. **Login bilang Admin**
2. **Pumunta sa Accounts Receivable:**
   - URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminAccountsReceivable/adminAccountsReceivable.php`
3. **Hanapin ang reservation na:**
   - May remaining balance (hindi pa fully paid)
   - Lumagpas na sa payment months (halimbawa: 53 months kung 50 months ang limit)
4. **Check ang "Penalty" column**
   - Dapat may amount na nakalagay

### Expected Result:
**Example Calculation:**
- Remaining Balance: ₱50,000
- Payment Months: 50
- Months Late: 3 months (53 - 50 = 3)
- Monthly Interest: 24% ÷ 12 = 2% = 0.02
- **Interest = ₱50,000 × 0.02 × 3 = ₱3,000**
- **Total Due = ₱50,000 + ₱3,000 = ₱53,000**

### ✅ Pass Criteria:
- [ ] May penalty amount sa table
- [ ] Tama ang calculation (Remaining Balance × 0.02 × Months Late)

---

## ✅ TEST 2: Payment Months (Adjustable by Admin)

### Goal:
Tingnan kung makita at ma-edit ang payment months sa Lot Types Management.

### Steps - Part A: Check Lot Types Management
1. **Login bilang Admin**
2. **Pumunta sa Lot Types Management:**
   - URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminLotTypes/adminLotTypes.php`
3. **Tingnan ang table:**
   - Dapat may column na "Payment Months"
   - May nakalagay na numbers (halimbawa: 50)
4. **Click "Edit" button** sa kahit anong lot type (halimbawa: Regular Lot)
5. **Tingnan ang modal:**
   - Dapat may field na "Payment Months"
   - May default value (halimbawa: 50)
6. **Change ang value:**
   - I-change mo sa 30
7. **Click "Save Changes"**
8. **Check ang table ulit:**
   - Dapat 30 na ang nakalagay sa "Payment Months" column

### Steps - Part B: Check Walk-in Reservation
1. **Pumunta sa Admin Cemetery Map:**
   - URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminCemeteryMap/adminCemeteryMap.php`
2. **Click "Walk-in Reservation" button** (green button)
3. **Tingnan ang "Type" dropdown:**
   - Dapat may nakalagay: `"Regular Lot - ₱50,000 - ₱1,000/month (30 months)"`
   - Kailangan match ang payment months na in-edit mo (30 months)
4. **Select ang lot type**
5. **Tingnan ang info na lumabas:**
   - Dapat may text: "Payable within 30 months. Interest (24% annual) applies after this period."
   - Dapat may text: "Minimum: ₱1,000.00 (monthly payment) | Payment Period: 30 months | Total: ₱50,000.00"

### ✅ Pass Criteria:
- [ ] May "Payment Months" column sa Lot Types table
- [ ] Pwedeng i-edit ang Payment Months
- [ ] Nagu-update sa table pagkatapos i-save
- [ ] Walk-in reservation dropdown shows correct payment months
- [ ] Info displays correctly kapag napili ang lot type

---

## ✅ TEST 3: Password Eye Icon - Walk-in Account Creation

### Goal:
Tingnan kung gumagana ang eye icon para makita ang password sa walk-in reservation.

### Steps:
1. **Login bilang Admin**
2. **Pumunta sa Admin Cemetery Map:**
   - URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminCemeteryMap/adminCemeteryMap.php`
3. **Click "Walk-in Reservation" button** (green button)
4. **Select "Create New Account" tab** (hindi "Select Existing Client")
5. **Scroll down sa "Initial Password" field**
6. **Type ng password:** Halimbawa, "test123"
   - Dapat may dots: •••••••
7. **Click ang eye icon (👁️)** na nasa tabi ng password field
   - **Expected:** Dapat makita mo na ang text: "test123"
   - Dapat nag-change ang icon sa eye-slash (👁️‍🗨️)
8. **Click ulit ang eye icon:**
   - **Expected:** Dapat naka-hide na ulit (•••••••)
   - Dapat nag-change ang icon pabalik sa eye (👁️)
9. **Test din sa "Confirm Password" field:**
   - Type password
   - Click eye icon
   - Dapat gumagana rin

### ✅ Pass Criteria:
- [ ] May eye icon button sa tabi ng "Initial Password" field
- [ ] Kapag nag-click, nakikita ang password as text
- [ ] Nag-change ang icon (eye → eye-slash)
- [ ] Kapag nag-click ulit, naka-hide na ang password
- [ ] Gumagana rin sa "Confirm Password" field

---

## ✅ TEST 4: Password Column + Eye Icon - User Management

### Goal:
Tingnan kung may Password column sa User Management at gumagana ang eye icons.

### Steps - Part A: Check Password Column
1. **Login bilang Admin**
2. **Pumunta sa User Management:**
   - URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminUserManagement/adminUserManagement.php`
3. **Tingnan ang table:**
   - Dapat may column na "Password" (pagkatapos ng "Email")
   - Dapat may nakalagay na "🔒 Hidden" sa lahat ng users

### Steps - Part B: Test Eye Icon sa Add New User
1. **Click "+ Add New User" button**
2. **Fill in ang user details**
3. **Tingnan ang "Initial Password" field:**
   - Type ng password (halimbawa: "newpass123")
   - Click ang eye icon (👁️) na nasa tabi
   - Dapat nag-show/hide ang password
4. **Test din sa "Confirm Password" field:**
   - Type password
   - Click eye icon
   - Dapat gumagana rin

### Steps - Part C: Test Eye Icon sa Change Password
1. **Sa User Management table, hanapin ang kahit anong user**
2. **Click ang key icon (🔑)** button
3. **Modal opens: "Admin Password Update"**
4. **Tingnan ang "New Password" field:**
   - Type ng password
   - Click ang eye icon (👁️) na nasa tabi
   - Dapat nag-show/hide ang password
5. **Test din sa "Confirm New Password" field:**
   - Type password
   - Click eye icon
   - Dapat gumagana rin

### ✅ Pass Criteria:
- [ ] May "Password" column sa User Management table (after Email)
- [ ] Shows "🔒 Hidden" para sa lahat ng users
- [ ] Eye icon gumagana sa "Add New User" modal (Initial Password)
- [ ] Eye icon gumagana sa "Add New User" modal (Confirm Password)
- [ ] Eye icon gumagana sa "Change Password" modal (New Password)
- [ ] Eye icon gumagana sa "Change Password" modal (Confirm New Password)

---

## ✅ TEST 5: Combine Accounts Receivable + Payment History

### Goal:
Tingnan kung may 2 tabs na (Accounts Receivable at Payment History) at gumagana ang Accept/Void buttons.

### Steps - Part A: Check Tabs
1. **Login bilang Admin**
2. **Pumunta sa Accounts Receivable:**
   - URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminAccountsReceivable/adminAccountsReceivable.php`
3. **Tingnan ang top ng page:**
   - Dapat may 2 tabs:
     - **"📄 Accounts Receivable"** tab (active by default)
     - **"📜 Payment History"** tab

### Steps - Part B: Check Accounts Receivable Tab
1. **Stay sa "Accounts Receivable" tab** (dapat default na active)
2. **Tingnan ang content:**
   - Dapat may summary cards (Total Outstanding, Total Overdue, etc.)
   - Dapat may table ng Outstanding Accounts
   - Dapat may search and filters
3. **Click ang eye icon (👁️)** sa kahit anong row
4. **Expected:** Dapat mag-open ang modal na may detailed information

### Steps - Part C: Check Payment History Tab
1. **Click ang "Payment History" tab**
2. **Tingnan ang table:**
   - Dapat may columns:
     - Date
     - Client Name
     - Reservation ID
     - Reference Number
     - Amount (₱)
     - Payment Method
     - Status
     - Actions
3. **Check kung may payments:**
   - Dapat may nakalagay na payments sa table

### Steps - Part D: Test Accept Payment
1. **Sa Payment History tab, hanapin ang payment na may status "Pending"**
2. **Tingnan ang Actions column:**
   - Dapat may green check button (✅)
3. **Click ang green check button (✅)**
4. **Expected:**
   - May confirmation dialog: "Are you sure you want to ACCEPT/CONFIRM this payment?..."
   - Click "OK"
   - May success message: "✅ Payment accepted successfully!"
   - Nag-change ang payment status to "Confirmed"
   - Nawala na ang green check button (kasi hindi na Pending)

### Steps - Part E: Test Void Payment
1. **Sa Payment History tab, hanapin ang payment na hindi "Void" o "Rejected"**
2. **Tingnan ang Actions column:**
   - Dapat may red ban button (🚫)
3. **Click ang red ban button (🚫)**
4. **Expected:**
   - May warning dialog: "⚠️ WARNING: Are you sure you want to VOID this payment?..."
   - Click "OK"
   - May success message: "✅ Payment voided successfully!"
   - Nag-change ang payment status to "Void"
   - Nawala na ang red ban button (kasi Void na)

### ✅ Pass Criteria:
- [ ] May 2 tabs: "Accounts Receivable" at "Payment History"
- [ ] Accounts Receivable tab shows outstanding accounts correctly
- [ ] Payment History tab loads and displays payments
- [ ] Green check button (✅) appears para sa Pending payments
- [ ] May confirmation dialog kapag nag-click ng Accept
- [ ] Nag-change ang status to "Confirmed" after accepting
- [ ] Red ban button (🚫) appears para sa non-Void payments
- [ ] May warning confirmation dialog kapag nag-click ng Void
- [ ] Nag-change ang status to "Void" after voiding
- [ ] Accept/Void buttons disappear after status change

---

## ✅ TEST 6: Issued Contract Column sa Lot History

### Goal:
Tingnan kung may "Issued Contract" column sa Reservation Management at gumagana ang contract button.

### Steps:
1. **Login bilang Admin o Secretary**
2. **Pumunta sa Reservation Management:**
   - URL: `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminReservation/adminReservation.php`
3. **Tingnan ang table headers:**
   - Dapat may column na "Issued Contract" (pagkatapos ng "Client ID")
   - Column order dapat:
     - Client Name
     - Address
     - Contact
     - Client ID (may eye icon button)
     - **Issued Contract** ← BAGONG COLUMN (dito dapat)
     - Reservation Date
     - Area
     - Block
     - Row
     - Lot
     - ... (etc.)
4. **Tingnan ang "Issued Contract" column:**
   - Dapat may blue button na may contract icon (📄) sa bawat row
5. **Click ang contract button (📄)**
6. **Expected:**
   - Dapat mag-open ang contract PDF sa new tab
   - PDF dapat may:
     - Client name
     - Lot details
     - Reservation information
7. **Check ang "Address" column:**
   - Dapat may nakalagay na "On Process" (hindi nag-change to actual addresses)

### ✅ Pass Criteria:
- [ ] May "Issued Contract" column (after Client ID column)
- [ ] May contract button (📄) sa bawat reservation
- [ ] Kapag nag-click, nag-o-open ang PDF sa new tab
- [ ] PDF contains correct reservation details
- [ ] Address column still shows "On Process" (hindi nag-change)

---

## 🐛 Common Issues & Solutions

### Issue: Eye icon hindi gumagana sa Walk-in Reservation
**Solution:**
- Check browser console (Press F12) para sa JavaScript errors
- Verify na may `togglePasswordVisibility` function: type `window.togglePasswordVisibility` sa console
- Clear browser cache (Ctrl+Shift+Delete)
- Hard refresh page (Ctrl+F5)

### Issue: Payment Months hindi lumalabas sa Walk-in Reservation
**Solution:**
- Verify na nai-run mo ang SQL migration
- Check `lot_types` table sa database - dapat may `paymentMonths` column
- Refresh ang page
- Check browser console para sa API errors kapag nagloload ng lot types

### Issue: Payment History tab hindi nagloload
**Solution:**
- Check browser console (F12) para sa API errors
- Verify na accessible ang `getPaymentHistory.php` API
- Check network tab para makita kung successful ang API request
- Verify na may Admin o Secretary role ang user

### Issue: Contract PDF hindi nag-o-open
**Solution:**
- Verify na may `contract_pdf.php` sa `cms.api` folder
- Check browser console para sa errors
- Verify na correctly passed ang `reservationId` sa URL
- Check kung may lahat ng required data ang reservation

### Issue: Interest calculation mali
**Solution:**
- Verify na may `paymentMonths` column sa `lot_types` table
- Check `getAccountsReceivable.php` - dapat gumagamit ng `paymentMonths` from lot type
- Verify ang formula: Remaining Balance × 0.02 × Months Late
- Check browser console para sa calculation errors

---

## 📊 Quick Test Summary

**Kailangan i-test lahat ng 6 Features:**

1. ✅ **Interest Calculation** - Accounts Receivable page
2. ✅ **Payment Months** - Lot Types Management + Walk-in Reservation
3. ✅ **Password Toggle (Walk-in)** - Walk-in Reservation → Create New Account
4. ✅ **Password Column + Toggle (User Mgmt)** - User Management page
5. ✅ **Combined AR + Payment History** - Accounts Receivable page (2 tabs)
6. ✅ **Issued Contract Column** - Reservation Management page

---

## 🔍 Browser Console Check

**Palaging check ang browser console (F12) para sa errors:**

1. Open browser Developer Tools (Press F12)
2. Pumunta sa "Console" tab
3. Tingnan kung may red error messages
4. Common errors to watch for:
   - `Uncaught ReferenceError: togglePasswordVisibility is not defined`
   - `Failed to fetch` (API errors)
   - `404 Not Found` (missing files)
   - `500 Internal Server Error` (PHP errors)

---

## ✅ Final Verification

Pagkatapos ma-test lahat, verify:
- [ ] Lahat ng 6 requirements gumagana
- [ ] Walang JavaScript errors sa console
- [ ] Walang PHP errors sa console
- [ ] Lahat ng buttons/links gumagana
- [ ] Lahat ng modals nag-o-open correctly
- [ ] Lahat ng confirmations lumalabas
- [ ] Lahat ng data tama ang display

---

## 📝 Test Results Template

**Gamitin ito para i-track ang testing:**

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
- Check browser console para sa errors
- Verify na tama ang database structure
- Check PHP error logs: `xampp/php/logs/php_error_log`
- Clear browser cache at try again

