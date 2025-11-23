# Testing Instructions for Walk-in Purchase & Client Features

## 1. Update Monthly Payments in Database

**Step 1:** Run the SQL script to update monthly payments:
- Open phpMyAdmin or your MySQL client
- Select your database
- Go to SQL tab
- Copy and paste the contents of `cms.api/update_lot_types_monthly_payments.sql`
- Execute the script

**Expected Result:** All lot types should have updated monthly payments:
- Lot Type 1: ₱1,000/month
- Lot Type 2: ₱1,200/month
- Lot Type 3: ₱1,400/month
- Lot Type 4: ₱10,000/month
- Lot Type 5: ₱12,000/month
- Lot Type 6: ₱6,000/month
- Lot Type 7: ₱15,000 (one-time)

---

## 2. Test Walk-in Purchase Flow (Admin/Secretary)

### Test Scenario 1: Create New Client Account

1. **Login as Admin or Secretary**
2. **Go to Cemetery Map page**
3. **Click "+ Walk-in Reservation" button**
4. **Step 1 - Lot Selection:**
   - Select an available lot from dropdown
   - Verify lot details auto-fill (Block, Area, Row, Lot Number)
   - Select Lot Type (e.g., "Regular Lot (₱50,000) - ₱1,000/month")
   - Select Burial Depth (4ft or 6ft)
   - Click "Next"

5. **Step 2 - Client Information:**
   - Select "Create New Client Account" radio button
   - Enter email address (e.g., `testclient@example.com`)
   - Enter Client Name
   - Enter Contact Number
   - Enter Address
   - Upload Valid ID
   - Enter Additional Notes
   - Click "Next"

6. **Step 3 - Payment:**
   - Select Payment Method (GCash, Bank Transfer, or Cash)
   - Enter Payment Amount (must be at least monthly minimum)
     - For Regular Lot (₱50,000): minimum ₱1,000
     - For Regular Lot (₱60,000): minimum ₱1,200
     - For Premium Lot (₱70,000): minimum ₱1,400
   - Upload Payment Proof
   - Enter Reference Number/Remarks
   - Click "Submit Reservation"

**Expected Results:**
- ✅ Success message with Contract Number and Reservation ID
- ✅ Lot status changes to "Reserved" (Yellow on map)
- ✅ Contract is automatically issued
- ✅ New user account is created
- ✅ Pin marker appears on the lot when clicked

### Test Scenario 2: Use Existing Client

1. Follow same steps but in Step 2:
   - Select "Select Existing Client" radio button
   - Choose existing client from dropdown
   - Client name and contact auto-fill
   - Complete remaining steps

**Expected Results:**
- ✅ Purchase linked to existing client account
- ✅ Contract issued
- ✅ Lot turns yellow on map

---

## 3. Test Client Side Features

### Test Scenario 1: Contract Search

1. **Login as Client** (use the account created in Test Scenario 1)
2. **Go to Cemetery Map page**
3. **Use the Search Bar** at the top:
   - Type lot number (e.g., "88")
   - Type contract number (e.g., "CTR-2024-")
   - Type client name
   
**Expected Results:**
- ✅ Purchased lots list filters as you type
- ✅ Matching lots are shown, others hidden

### Test Scenario 2: View Purchased Lot Details

1. **On Client Map page:**
2. **Click on a purchased lot** (your own lot - should be yellow or unique color)
3. **Verify:**
   - Pin marker appears with "Lot X" and "Here" caption
   - Side panel appears on the right showing:
     - Contract Number
     - Client Name
     - Contact
     - Address
     - Valid ID link
     - Lot Details (Area, Block, Row, Lot Number)
     - Lot Type
     - Amount
     - Issued Date
     - "View Contract PDF" button
   - Popup also shows contract information

**Expected Results:**
- ✅ Side panel displays all contract details
- ✅ Can view Valid ID
- ✅ Can download Contract PDF

### Test Scenario 3: Navigate from Purchased Lots List

1. **On Client Map page:**
2. **Look at "All Purchased Lots" panel** on the right
3. **Click on any lot in the list**
4. **Verify:**
   - Map zooms to that lot
   - Pin marker appears
   - Side panel shows details
   - Popup shows contract info

**Expected Results:**
- ✅ Map navigates to selected lot
- ✅ Details are displayed

---

## 4. Test Map Status Updates

### Test Scenario 1: Lot Turns Yellow After First Payment

1. **As Admin/Secretary:**
2. **Complete a walk-in purchase** with first payment
3. **Go to Cemetery Map**
4. **Find the purchased lot on the map**

**Expected Results:**
- ✅ Lot appears **Yellow** (Reserved status)
- ✅ Lot is searchable by client name
- ✅ Clicking lot shows pin marker

### Test Scenario 2: Payment Validation

1. **As Admin/Secretary:**
2. **Start walk-in purchase**
3. **In Payment step, try to enter amount below minimum:**
   - For Regular Lot (₱50,000): Try ₱500 (should show error)
   - For Regular Lot (₱60,000): Try ₱1,000 (should show error)
   - For Premium Lot (₱70,000): Try ₱1,200 (should show error)

**Expected Results:**
- ✅ Error message appears: "Amount must be at least ₱X,XXX.XX"
- ✅ Form cannot be submitted
- ✅ Error clears when valid amount is entered

---

## 5. Test Account Creation

### Verify New Account Created

1. **After completing walk-in purchase with new client:**
2. **Logout from Admin/Secretary account**
3. **Try to login with the email used in walk-in purchase**
4. **Note:** Password is auto-generated (check database or implement password reset)

**Expected Results:**
- ✅ Account exists in database
- ✅ Can login (if password is known/reset)

---

## 6. Test Contract Issuance

### Verify Contract is Created

1. **After walk-in purchase:**
2. **Check database:**
   ```sql
   SELECT * FROM contracts WHERE reservationId = [reservation_id];
   ```
3. **Or check via API:**
   - As client, go to map and click purchased lot
   - Contract details should appear

**Expected Results:**
- ✅ Contract record exists
- ✅ Contract number format: CTR-YYYY-XXXXXX
- ✅ Status is "Active"
- ✅ Contract PDF can be generated

---

## Common Issues & Solutions

### Issue: Monthly payment validation not working
**Solution:** Make sure SQL script was executed to update `lot_types` table

### Issue: Side panel not showing
**Solution:** 
- Check browser console for errors
- Verify `lotDetailsPanel` element exists in HTML
- Make sure lot belongs to logged-in user

### Issue: Contract not appearing
**Solution:**
- Check if contract was created in database
- Verify reservation status is "Reserved"
- Check API response in browser Network tab

### Issue: Pin marker not appearing
**Solution:**
- Check if `markerSource` and `markerLayer` are created
- Verify OpenLayers is loaded
- Check browser console for JavaScript errors

---

## Quick Test Checklist

- [ ] SQL script executed successfully
- [ ] Walk-in purchase creates new account
- [ ] Walk-in purchase uses existing account
- [ ] Payment validation works (minimum amount)
- [ ] Contract is auto-issued
- [ ] Lot turns yellow after purchase
- [ ] Pin marker appears on click
- [ ] Client can search contracts
- [ ] Side panel shows lot details
- [ ] Purchased lots list works
- [ ] Navigation from list works
- [ ] Contract PDF can be viewed

---

## Database Queries for Verification

```sql
-- Check monthly payments updated
SELECT lotTypeId, typeName, price, monthlyPayment FROM lot_types;

-- Check contracts created
SELECT c.*, r.clientName, r.lotNumber 
FROM contracts c 
JOIN reservations r ON c.reservationId = r.reservationId 
ORDER BY c.createdAt DESC LIMIT 5;

-- Check reservations with payments
SELECT r.*, 
       (SELECT SUM(amount) FROM payments WHERE reservationId = r.reservationId AND status = 'Confirmed') as totalPaid
FROM reservations r 
WHERE status = 'Reserved' 
ORDER BY r.createdAt DESC LIMIT 5;
```

