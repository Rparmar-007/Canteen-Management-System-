-- =====================================================
-- OPTIONAL migration for an EXISTING canteen_db database
-- (XAMPP / MariaDB). Safe to run more than once.
-- The PHP code also works WITHOUT this file; it only adds
-- the columns so that the delivery address and payment
-- details get saved and shown in the admin panel.
-- =====================================================
USE canteen_db;

ALTER TABLE food_items ADD COLUMN IF NOT EXISTS status VARCHAR(20) DEFAULT 'available';

ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_method VARCHAR(20) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_status VARCHAR(20) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS transaction_id VARCHAR(100) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS address TEXT;
