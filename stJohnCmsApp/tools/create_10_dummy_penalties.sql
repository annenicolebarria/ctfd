-- create_10_dummy_penalties.sql
-- Inserts 10 dummy reservations (dated in the past) and partial confirmed payments
-- Uses the 3 lotIds you provided and fills the remaining from available lots.
-- Run in phpMyAdmin or your MySQL client while connected to the app database.

-- CONFIG: change these if you want a different admin/user owner or contact
-- Set these to your account so dummy reservations belong to you
SET @userId = 58; -- owner of the reservations (user with email eenhn@gmail.com)
SET @contact = '09171234567';
SET @monthsAgo = 120; -- months back for reservationDate (120 > 50 to trigger penalty)

START TRANSACTION;

-- Prepare list of lotIds: the ones you gave plus automatically-picked available lots to reach 10 total
DROP TEMPORARY TABLE IF EXISTS tmp_lots;
CREATE TEMPORARY TABLE tmp_lots (lotId INT PRIMARY KEY);

-- Add the explicit lots you provided
INSERT INTO tmp_lots (lotId) VALUES (10008),(10058),(10057);

-- Add more available lots to fill up to 10 entries (7 more)
INSERT INTO tmp_lots (lotId)
SELECT lotId FROM lots
WHERE status = 'Available' AND lotId NOT IN (10008,10058,10057)
LIMIT 7;

-- Insert reservations for all selected lots (reservationDate moved back by @monthsAgo months)
INSERT INTO reservations (userId, lotId, clientName, address, contactNumber, clientValidId, reservationDate, area, block, rowNumber, lotNumber, burialDepth, notes, status, createdAt, lotTypeId)
SELECT
  @userId,
  l.lotId,
  CONCAT('DUMMY PENALTY ', l.lotId) AS clientName,
  'N/A' AS address,
  @contact AS contactNumber,
  'N/A' AS clientValidId,
  DATE_SUB(CURDATE(), INTERVAL @monthsAgo MONTH) AS reservationDate,
  l.area, l.block, l.rowNumber, l.lotNumber,
  '4ft' AS burialDepth,
  'Dummy reservation for penalty testing' AS notes,
  'Reserved' AS status,
  NOW() AS createdAt,
  l.lotTypeId
FROM lots l
JOIN tmp_lots t ON l.lotId = t.lotId;

-- Mark those lots as reserved and assign to the user
UPDATE lots SET status = 'Reserved', userId = @userId, updatedAt = NOW()
WHERE lotId IN (SELECT lotId FROM tmp_lots);

-- Insert a partial confirmed payment for each newly-created reservation.
-- Payment amount chosen as a partial payment (100000 for expensive lots, 10000 otherwise).
INSERT INTO payments (reservationId, lotId, userId, clientName, paymentMethodId, month, amount, reference, document, status, createdAt)
SELECT
  r.reservationId,
  r.lotId,
  r.userId,
  r.clientName,
  3 AS paymentMethodId,
  DATE_FORMAT(NOW(), '%M %Y') AS month,
  CASE WHEN lt.price >= 100000 THEN 100000.00 ELSE 10000.00 END AS amount,
  CONCAT('DUMMY-PEN-', r.lotId, '-', FLOOR(RAND()*10000)) AS reference,
  '' AS document,
  'Confirmed' AS status,
  NOW() AS createdAt
FROM reservations r
JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
JOIN tmp_lots t ON r.lotId = t.lotId
WHERE r.clientName LIKE 'DUMMY PENALTY %' AND r.createdAt >= DATE_SUB(NOW(), INTERVAL 1 HOUR);

COMMIT;

-- Verification queries (run after the script)
-- SELECT r.reservationId, r.clientName, r.reservationDate, lt.price, r.lotTypeId FROM reservations r LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId WHERE r.clientName LIKE 'DUMMY PENALTY %' ORDER BY r.reservationId DESC LIMIT 10;
-- SELECT * FROM payments WHERE reference LIKE 'DUMMY-PEN-%' ORDER BY paymentId DESC LIMIT 10;
-- After running, open the Accounts Receivable admin page and search for the created client names (e.g., 'DUMMY PENALTY 10008').
