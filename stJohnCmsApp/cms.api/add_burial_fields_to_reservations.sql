-- Add dateOfDeath and placeOfDeath columns to reservations table if they don't exist
-- These columns store burial information that will be displayed in the contract PDF

-- Add dateOfDeath column if it doesn't exist
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'reservations' 
    AND COLUMN_NAME = 'dateOfDeath'
);

SET @sql = IF(@col_exists = 0,
    'ALTER TABLE reservations ADD COLUMN dateOfDeath DATE NULL DEFAULT NULL AFTER burialDate',
    'SELECT "dateOfDeath column already exists" AS message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add placeOfDeath column if it doesn't exist
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'reservations' 
    AND COLUMN_NAME = 'placeOfDeath'
);

SET @sql = IF(@col_exists = 0,
    'ALTER TABLE reservations ADD COLUMN placeOfDeath VARCHAR(255) NULL DEFAULT NULL AFTER dateOfDeath',
    'SELECT "placeOfDeath column already exists" AS message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Alternative simpler version (if the above doesn't work, use this):
-- ALTER TABLE reservations ADD COLUMN dateOfDeath DATE NULL DEFAULT NULL AFTER burialDate;
-- ALTER TABLE reservations ADD COLUMN placeOfDeath VARCHAR(255) NULL DEFAULT NULL AFTER dateOfDeath;

