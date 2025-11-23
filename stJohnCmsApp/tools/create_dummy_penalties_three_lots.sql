-- create_dummy_penalties_three_lots.sql
-- Creates overdue dummy reservations + partial confirmed payments for specific lotIds
-- Idempotent: will not duplicate if a DUMMY reservation already exists for the lot
-- Usage: run in phpMyAdmin SQL tab or run via mysql client

SET @userId = 58; -- your userId (eenhn@gmail.com)
SET @contact = '09171234567';
SET @monthsAgo = 120; -- make reservationDate 10 years ago so it's overdue
SET @paidAmount = 10000.00; -- partial payment amount

START TRANSACTION;

-- For each lot, insert a reservation only if not already present
INSERT INTO reservations (userId, lotId, clientName, address, contactNumber, clientValidId, reservationDate, area, block, rowNumber, lotNumber, burialDepth, notes, status, createdAt, lotTypeId)
SELECT
  @userId,
  l.lotId,
  CONCAT('DUMMY PENALTY ', l.lotId) AS clientName,
  COALESCE(l.address, 'N/A') AS address,
  @contact AS contactNumber,
  'N/A' AS clientValidId,
  DATE_SUB(CURDATE(), INTERVAL @monthsAgo MONTH) AS reservationDate,
  l.area, l.block, l.rowNumber, l.lotNumber,
  '4ft' AS burialDepth,
  'Dummy reservation for penalty testing (auto-inserted)' AS notes,
  'Reserved' AS status,
  NOW() AS createdAt,
  l.lotTypeId
FROM lots l
WHERE l.lotId IN (10008,10058,10057)
  AND NOT EXISTS (
    SELECT 1 FROM reservations r WHERE r.lotId = l.lotId AND r.clientName = CONCAT('DUMMY PENALTY ', l.lotId)
  );

-- Assign those lots to the user and mark Reserved (safe to run multiple times)
UPDATE lots SET status = 'Reserved', userId = @userId, updatedAt = NOW()
WHERE lotId IN (10008,10058,10057);

-- Insert a confirmed partial payment for each reservation that doesn't already have a DUMMY payment
INSERT INTO payments (reservationId, lotId, userId, clientName, paymentMethodId, month, amount, reference, document, status, createdAt)
SELECT
  r.reservationId,
  r.lotId,
  r.userId,
  r.clientName,
  3 AS paymentMethodId,
  DATE_FORMAT(NOW(), '%M %Y') AS month,
  CASE WHEN lt.price >= 100000 THEN 100000.00 ELSE @paidAmount END AS amount,
  CONCAT('DUMMY-PEN-', r.lotId, '-', FLOOR(RAND()*10000)) AS reference,
  '' AS document,
  'Confirmed' AS status,
  NOW() AS createdAt
FROM reservations r
JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
LEFT JOIN (
  SELECT reservationId FROM payments WHERE reference LIKE 'DUMMY-PEN-%' GROUP BY reservationId
) existing ON existing.reservationId = r.reservationId
WHERE r.lotId IN (10008,10058,10057)
  AND r.clientName = CONCAT('DUMMY PENALTY ', r.lotId)
  AND existing.reservationId IS NULL;

COMMIT;

-- Verification (run these after executing the script):
-- 1) Check created reservations:
-- SELECT reservationId, clientName, reservationDate, lotId, lotTypeId FROM reservations WHERE clientName LIKE 'DUMMY PENALTY %' AND lotId IN (10008,10058,10057);

-- 2) Check payments:
-- SELECT paymentId, reservationId, lotId, amount, status, reference, createdAt FROM payments WHERE reference LIKE 'DUMMY-PEN-%' AND lotId IN (10008,10058,10057);

-- 3) Diagnostic interest calculation (verify expectedInterest > 0):
-- (Paste/run the diagnostic SELECT from earlier conversation if needed.)
