-- Add password_changed field to approved_students table
ALTER TABLE `approved_students` 
ADD COLUMN `password_changed` tinyint(1) NOT NULL DEFAULT 0 AFTER `default_password`;

-- Update existing records to have password_changed = 0 (default passwords not changed)
UPDATE `approved_students` SET `password_changed` = 0 WHERE `password_changed` IS NULL;


