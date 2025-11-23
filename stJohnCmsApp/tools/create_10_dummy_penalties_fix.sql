-- create_10_dummy_penalties_fix.sql
-- This script inserts a small partial 'Confirmed' payment for any reservation
-- that was created by the earlier `create_10_dummy_penalties.sql` but does not
-- have a Confirmed payment yet. It is safe to run multiple times.

START TRANSACTION;

INSERT INTO payments (reservationId, lotId, userId, clientName, paymentMethodId, month, amount, reference, document, status, createdAt)
SELECT
  r.reservationId,
  r.lotId,
  r.userId,
  r.clientName,
  3 AS paymentMethodId,
  DATE_FORMAT(NOW(), '%M %Y') AS month,
  CASE WHEN lt.price >= 100000 THEN 100000.00 ELSE 10000.00 END AS amount,
  CONCAT('DUMMY-PEN-FIX-', r.lotId, '-', FLOOR(RAND()*10000)) AS reference,
  '' AS document,
  'Confirmed' AS status,
  NOW() AS createdAt
FROM reservations r
JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
LEFT JOIN (
  SELECT reservationId FROM payments WHERE status = 'Confirmed' GROUP BY reservationId
) p ON p.reservationId = r.reservationId
WHERE r.clientName LIKE 'DUMMY PENALTY %' AND p.reservationId IS NULL;

COMMIT;

-- After running, re-run the diagnostic query from the admin to confirm expectedInterest > 0.
-- Diagnostic query (copy/paste in phpMyAdmin to see computed values):
-- SELECT r.reservationId, r.clientName, r.reservationDate, lt.price,
--   COALESCE(lt.paymentMonths,50) AS paymentMonths,
--   COALESCE(p.totalPaid,0) AS totalPaid,
--   GREATEST(0, lt.price - COALESCE(p.totalPaid,0)) AS outstanding,
--   ROUND(DATEDIFF(CURDATE(), r.reservationDate)/30,2) AS monthsSinceReservation,
--   GREATEST(0, ROUND(DATEDIFF(CURDATE(), r.reservationDate)/30,2) - COALESCE(lt.paymentMonths,50)) AS monthsLate,
--   ROUND(GREATEST(0, lt.price - COALESCE(p.totalPaid,0)) * 0.02 * GREATEST(0, ROUND(DATEDIFF(CURDATE(), r.reservationDate)/30,2) - COALESCE(lt.paymentMonths,50)),2) AS expectedInterest
-- FROM reservations r
-- JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
-- LEFT JOIN (
--   SELECT reservationId, SUM(amount) AS totalPaid FROM payments WHERE status = 'Confirmed' GROUP BY reservationId
-- ) p ON p.reservationId = r.reservationId
-- WHERE r.clientName LIKE 'DUMMY PENALTY %'
-- ORDER BY r.reservationId DESC;
