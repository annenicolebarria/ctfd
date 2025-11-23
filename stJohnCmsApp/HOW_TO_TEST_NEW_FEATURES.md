# How to Test the New Features

## Step 1: Run SQL Migration First ⚠️ IMPORTANT

**Before testing any features, you need to add the `paymentMonths` column to your database:**

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select database: `cmsdb`
3. Go to SQL tab
4. Copy and paste this SQL:

```sql
ALTER TABLE lot_types 
ADD COLUMN IF NOT EXISTS paymentMonths INT DEFAULT 50 COMMENT 'Number of months to pay the lot (default 50 months)';

UPDATE lot_types SET paymentMonths = 50 WHERE paymentMonths IS NULL;
```

5. Click "Go" to execute

**Verify it worked:**
- Go to `lot_types` table
- Check Structure tab
- You should see `paymentMonths` column with default value 50

---

## Step 2: Test Adjustable Payment Months (Lot Types Management)

**URL:** `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminLotTypes/adminLotTypes.php`

### Test Steps:
1. Login as Admin
2. Go to **Admin Tools** → **Lot Types Management**
3. Check the table - you should see a new **"Payment Months"** column
4. Click **"Edit"** on any lot type
5. In the modal, you should see a new field: **"Payment Months"** (should show 50 by default)
6. Change it to **30** (for example)
7. Click **"Save Changes"**
8. Check the table again - the payment months should be updated to 30
9. **Verify in database:**
   - Go to phpMyAdmin → `lot_types` table
   - Check if `paymentMonths` column was updated

---

## Step 3: Test Interest Calculation (24% Annual)

**How to verify interest is calculated correctly:**

### Test Scenario:
- Lot price: ₱500,000
- Total paid: ₱450,000
- Remaining balance: ₱50,000
- Payment months: 50
- Months since reservation: 53 (3 months late)

**Expected Interest:**
- Monthly interest rate: 24% ÷ 12 = 2% = 0.02
- Months late: 53 - 50 = 3 months
- Interest: ₱50,000 × 0.02 × 3 = ₱3,000
- Total with interest: ₱50,000 + ₱3,000 = ₱53,000

### Test Steps:

1. **Go to Accounts Receivable:**
   - `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminAccountsReceivable/adminAccountsReceivable.php`
   
2. **Look for a reservation that is:**
   - Past the payment months (e.g., 53 months since reservation if payment months is 50)
   - Has remaining balance (not fully paid)
   
3. **Check the "Penalty/Interest" column:**
   - Should show interest based on: (remaining balance × 0.02 × months late)
   
4. **Click eye icon** to view details
   - Check if interest is displayed correctly

**OR Test on Client Side:**
- `http://localhost/stJohnCmsApp/cmsApp/frontend/client/payment/payment.php`
- Check "Payment Summary" for your reservations
- Should show interest if you're past the payment months

---

## Step 4: Test Password Visibility Toggle

### A. Walk-in Account Creation (Admin Cemetery Map)

**URL:** `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminCemeteryMap/adminCemeteryMap.php`

1. Click **"Walk-in Reservation"** or any walk-in modal
2. Select **"Create New Account"** tab
3. Find **"Initial Password"** field
4. **Click the eye icon** (👁️) next to the password field
5. Password should toggle between visible (text) and hidden (dots)
6. Try the same with **"Confirm Password"** field

### B. User Management - Create User

**URL:** `http://localhost/stJohnCmsApp/cmsApp/frontend/admin/adminUserManagement/adminUserManagement.php`

1. Click **"+ Add New User"** button
2. Fill in user details
3. In **"Initial Password"** field, click the **eye icon**
4. Password should show/hide
5. Try the same with **"Confirm Password"** field

### C. User Management - Change Password

1. In User Management table, click the **key icon** (🔑) on any user
2. **"Admin Password Update"** modal opens
3. In **"New Password"** field, click the **eye icon**
4. Password should toggle visibility
5. Try the same with **"Confirm New Password"** field

### D. User Management - Password Column

1. In User Management table, check if there's a **"Password"** column
2. Should show **"🔒 Hidden"** for all users (since passwords are hashed, we can't show them)

---

## Step 5: Test Interest with Different Payment Months

1. **Change Payment Months for a lot type:**
   - Go to Lot Types Management
   - Edit a lot type
   - Change **Payment Months** from 50 to 30
   - Save

2. **Check Accounts Receivable:**
   - Reservations using that lot type should now calculate interest differently
   - Interest should start after 30 months instead of 50 months

3. **Example:**
   - Lot type with Payment Months = 30
   - Reservation date: 35 months ago
   - Months late: 35 - 30 = 5 months
   - Remaining balance: ₱50,000
   - Interest: ₱50,000 × 0.02 × 5 = ₱5,000

---

## Step 6: Verify All Calculations

### Check Browser Console:
1. Open browser Developer Tools (F12)
2. Go to **Console** tab
3. Look for any JavaScript errors
4. Should be no errors related to:
   - `paymentMonths`
   - `togglePasswordVisibility`
   - Interest calculations

### Check Network Requests:
1. In Developer Tools, go to **Network** tab
2. Test the features
3. Check API calls to:
   - `getLotTypes.php` - should return `paymentMonths`
   - `getAccountsReceivable.php` - should calculate interest correctly
   - `updateLotType.php` - should save `paymentMonths`

---

## Common Issues & Solutions:

### Issue: Payment Months column not showing
**Solution:**
- Make sure SQL migration was run
- Clear browser cache
- Check database structure

### Issue: Interest not calculating
**Solution:**
- Check if `paymentMonths` column exists in database
- Verify lot type has `paymentMonths` set
- Check browser console for errors

### Issue: Password toggle not working
**Solution:**
- Check browser console for JavaScript errors
- Make sure eye icon button has `onclick="togglePasswordVisibility(...)"`
- Verify function exists in JavaScript file

### Issue: Changes not saving
**Solution:**
- Check browser console for API errors
- Verify you're logged in as Admin
- Check database permissions

---

## Quick Test Checklist:

- [ ] SQL migration executed successfully
- [ ] Payment Months column visible in Lot Types table
- [ ] Can edit Payment Months in Lot Types Management
- [ ] Interest calculates correctly (24% annual = 2% monthly)
- [ ] Password visibility toggle works in Walk-in forms
- [ ] Password visibility toggle works in User Management
- [ ] Password column shows in User Management table
- [ ] Interest updates when Payment Months changes
- [ ] No JavaScript errors in browser console
- [ ] No PHP errors in browser console

---

## Need Help?

If something doesn't work:
1. Check browser console (F12) for errors
2. Check PHP error logs (usually in `xampp/php/logs/` or `xampp/apache/logs/`)
3. Verify database structure matches expected schema
4. Clear browser cache and try again

