-- Update monthly payments for lot types
-- All lots are payable within 50 months (4 years and 2 months)

UPDATE lot_types SET monthlyPayment = 1000 WHERE lotTypeId = 1; -- Regular Lot (₱50,000) - ₱1,000/month
UPDATE lot_types SET monthlyPayment = 1200 WHERE lotTypeId = 2; -- Regular Lot (₱60,000) - ₱1,200/month
UPDATE lot_types SET monthlyPayment = 1400 WHERE lotTypeId = 3; -- Premium Lot (₱70,000) - ₱1,400/month
UPDATE lot_types SET monthlyPayment = 10000 WHERE lotTypeId = 4; -- Mausoleum Inside (₱500,000) - ₱10,000/month
UPDATE lot_types SET monthlyPayment = 12000 WHERE lotTypeId = 5; -- Mausoleum Roadside (₱600,000) - ₱12,000/month
UPDATE lot_types SET monthlyPayment = 6000 WHERE lotTypeId = 6; -- 4-Lot Package (₱300,000) - ₱6,000/month
UPDATE lot_types SET monthlyPayment = 15000 WHERE lotTypeId = 7; -- Exhumation (₱15,000) - One-time payment (full amount)

