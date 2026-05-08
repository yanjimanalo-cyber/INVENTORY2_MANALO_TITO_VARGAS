-- ================================================================
-- migration.sql  (UPDATED — safe to run even if partially done)
-- Run this in phpMyAdmin → your database → SQL tab → click Go
-- ================================================================

-- Step 1: Add user_id column to customers table
-- "ADD COLUMN IF NOT EXISTS" means it won't crash if already added
ALTER TABLE `customers`
  ADD COLUMN IF NOT EXISTS `user_id` INT NULL DEFAULT NULL;

-- Step 2: Confirm it worked — you should see user_id in the list
DESCRIBE `customers`;
