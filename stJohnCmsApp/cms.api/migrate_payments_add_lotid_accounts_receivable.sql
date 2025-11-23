-- Migration: Add lotId to payments and create accounts_receivable table
-- Goal: Connect payments directly to lots and track payments in accounts receivable

-- Step 1: Add lotId column to payments table (only if it doesn't exist)
SET @dbname = DATABASE();
SET @tablename = "payments";
SET @columnname = "lotId";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 'Column lotId already exists in payments table.' AS result;",
  CONCAT("ALTER TABLE `", @tablename, "` ADD COLUMN `", @columnname, "` INT(11) NULL AFTER `reservationId`;")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Step 2: Populate lotId for existing payments based on reservationId
UPDATE `payments` p
INNER JOIN `reservations` r ON p.reservationId = r.reservationId
SET p.lotId = r.lotId
WHERE p.lotId IS NULL;

-- Step 3: Make lotId NOT NULL after populating existing data (only if column exists and has NULL values)
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
      AND (is_nullable = 'YES')
  ) > 0,
  CONCAT("ALTER TABLE `", @tablename, "` MODIFY COLUMN `", @columnname, "` INT(11) NOT NULL;"),
  "SELECT 'Column lotId is already NOT NULL.' AS result;"
));
PREPARE modifyIfNullable FROM @preparedStatement;
EXECUTE modifyIfNullable;
DEALLOCATE PREPARE modifyIfNullable;

-- Step 4: Add foreign key constraint (only if it doesn't exist)
SET @constraint_name = "fk_payments_lot";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (constraint_name = @constraint_name)
      AND (constraint_type = 'FOREIGN KEY')
  ) > 0,
  "SELECT 'Foreign key fk_payments_lot already exists.' AS result;",
  CONCAT("ALTER TABLE `", @tablename, "` ADD CONSTRAINT `", @constraint_name, "` FOREIGN KEY (`", @columnname, "`) REFERENCES `lots` (`lotId`) ON DELETE CASCADE ON UPDATE CASCADE;")
));
PREPARE addFKIfNotExists FROM @preparedStatement;
EXECUTE addFKIfNotExists;
DEALLOCATE PREPARE addFKIfNotExists;

-- Step 5: Create accounts_receivable table to track payments
CREATE TABLE IF NOT EXISTS `accounts_receivable` (
  `arId` INT(11) NOT NULL AUTO_INCREMENT,
  `reservationId` INT(11) NOT NULL,
  `lotId` INT(11) NOT NULL,
  `userId` INT(11) NOT NULL,
  `paymentId` INT(11) NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `paymentDate` DATETIME NOT NULL,
  `status` ENUM('Pending', 'Confirmed', 'Paid', 'Rejected') DEFAULT 'Confirmed',
  `createdAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`arId`),
  KEY `idx_reservation` (`reservationId`),
  KEY `idx_lot` (`lotId`),
  KEY `idx_user` (`userId`),
  KEY `idx_payment` (`paymentId`),
  CONSTRAINT `fk_ar_reservation` FOREIGN KEY (`reservationId`) REFERENCES `reservations` (`reservationId`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ar_lot` FOREIGN KEY (`lotId`) REFERENCES `lots` (`lotId`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ar_user` FOREIGN KEY (`userId`) REFERENCES `user` (`userId`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ar_payment` FOREIGN KEY (`paymentId`) REFERENCES `payments` (`paymentId`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Step 6: Populate accounts_receivable with existing confirmed/paid payments
INSERT INTO `accounts_receivable` (`reservationId`, `lotId`, `userId`, `paymentId`, `amount`, `paymentDate`, `status`, `createdAt`, `updatedAt`)
SELECT 
    p.reservationId,
    p.lotId,
    p.userId,
    p.paymentId,
    p.amount,
    p.datePaid,
    p.status,
    p.createdAt,
    p.updatedAt
FROM `payments` p
WHERE p.status IN ('Confirmed', 'Paid')
AND p.lotId IS NOT NULL
ON DUPLICATE KEY UPDATE
    `updatedAt` = VALUES(`updatedAt`);

