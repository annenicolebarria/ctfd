-- create_dummy_penalty.sql
-- Run this in phpMyAdmin or your MySQL client after picking an available lotId and existing userId.
-- Replace the placeholders as instructed below.

-- 1) Find an available lot and its lotTypeId (run this first):
-- SELECT lotId, lotTypeId, status FROM lots WHERE status = 'Available' LIMIT 10;

-- 2) Choose a lotId and lotTypeId from the result above and replace <LOT_ID> and <LOTTYPE_ID> below.
--    Choose an existing admin/user id for owner, e.g. userId = 1. Replace <USER_ID> as needed.
--    monthsAgo controls how far in the past the reservationDate will be (e.g., 60 months => 5 years => will trigger late interest if paymentMonths=50)

SET @lotId = <LOT_ID>;
SET @lotTypeId = <LOTTYPE_ID>;
SET @userId = <USER_ID>;
SET @monthsAgo = 60; -- change to number of months back you want the reservation date
SET @paidAmount = 40000.00; -- how much the dummy client already paid
SET @clientName = 'DUMMY PENALTY TEST';
SET @contact = '09171234567';

START TRANSACTION;

-- 3) Insert reservation (let the DB set reservationId via AUTO_INCREMENT)
INSERT INTO reservations (
    userId, lotId, clientName, address, contactNumber, clientValidId,
    reservationDate, area, block, rowNumber, lotNumber, burialDepth, notes, status, createdAt, lotTypeId
) VALUES (
    @userId, @lotId, @clientName, 'N/A', @contact, 'N/A',
    DATE_SUB(CURDATE(), INTERVAL @monthsAgo MONTH), 'N/A', 'N/A', 'N/A', 'N/A', '4ft', 'Dummy reservation for penalty testing', 'Reserved', NOW(), @lotTypeId
);

SET @reservationId = LAST_INSERT_ID();

-- 4) Mark the lot reserved and assign to user
UPDATE lots SET status = 'Reserved', userId = @userId, updatedAt = NOW() WHERE lotId = @lotId;

-- 5) Insert a confirmed payment (partial) using the payments columns your app expects.
--    Adjust columns if your payments table schema differs. This matches the prepared statements used by createWalkInReservation.php
INSERT INTO payments (
    reservationId, lotId, userId, clientName, paymentMethodId, month, amount, reference, document, status, createdAt
) VALUES (
    @reservationId, @lotId, @userId, @clientName, 3, DATE_FORMAT(NOW(), '%M %Y'), @paidAmount, 'DUMMY-PEN-001', '', 'Confirmed', NOW()
);

COMMIT;

-- 6) Verify the created reservation and payments (run):
-- SELECT r.reservationId, r.clientName, r.reservationDate, lt.price, r.lotTypeId FROM reservations r LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId WHERE r.reservationId = @reservationId;
-- SELECT * FROM payments WHERE reservationId = @reservationId;
-- Then open admin Accounts Receivable page; the interest/penalty should be calculated by getAccountsReceivable.php based on monthsLate.
