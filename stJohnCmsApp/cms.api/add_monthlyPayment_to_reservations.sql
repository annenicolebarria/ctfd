-- Add monthlyPayment column to reservations table
-- This stores the monthly payment value at the time of reservation creation
-- This ensures that when admin changes monthly payment in lot_types,
-- existing contracts/reservations will still use their original monthly payment

-- Check if column exists before adding
SET @column_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'reservations' 
    AND COLUMN_NAME = 'monthlyPayment'
);

-- Add column if it doesn't exist
SET @sql = IF(@column_exists = 0,
    'ALTER TABLE reservations ADD COLUMN monthlyPayment DECIMAL(10, 2) DEFAULT NULL AFTER lotTypeId',
    'SELECT "Column monthlyPayment already exists" AS message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Backfill existing reservations with monthlyPayment from lot_types
UPDATE reservations r
LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
SET r.monthlyPayment = lt.monthlyPayment
WHERE r.monthlyPayment IS NULL AND lt.monthlyPayment IS NOT NULL;

