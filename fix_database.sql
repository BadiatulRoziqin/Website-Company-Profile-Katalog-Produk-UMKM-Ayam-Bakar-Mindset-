-- Fix product_views table by adding timestamps manually
ALTER TABLE `product_views` ADD COLUMN `created_at` TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE `product_views` ADD COLUMN `updated_at` TIMESTAMP NULL DEFAULT NULL;

-- Update existing records to have current timestamp
UPDATE `product_views` SET `created_at` = NOW(), `updated_at` = NOW() WHERE `created_at` IS NULL;
