-- Add paymentMonths column to lot_types table
-- This allows admin to adjust the payment timeframe (default 50 months)

ALTER TABLE lot_types 
ADD COLUMN IF NOT EXISTS paymentMonths INT DEFAULT 50 COMMENT 'Number of months to pay the lot (default 50 months)';

-- Set default value for existing lot types
UPDATE lot_types SET paymentMonths = 50 WHERE paymentMonths IS NULL;

