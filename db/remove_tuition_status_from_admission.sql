-- Remove tuition status from admission and registrar views
-- This script removes tuition status display and functionality from admission and registrar accounts
-- while keeping the tuition_status column in the database for other features (treasury, etc.)

-- Note: The tuition_status column will remain in the admission_users table
-- but will not be displayed or used in admission and registrar interfaces

-- The following changes have been made in the code:
-- 1. Removed tuition status display from admission.php
-- 2. Removed tuition status filter and column from staff.php (registrar portal)
-- 3. Removed tuition status from staff_handler/get_applications.php
-- 4. Removed tuition status from generate_application_status.php
-- 5. Removed tuition status from get_application_status.php

-- The tuition_status column remains in the database for:
-- - Treasury system integration
-- - Payment processing
-- - Financial reporting
-- - Other administrative functions

-- No database changes are needed - this is purely a frontend/display change
-- The tuition_status column in admission_users table remains intact

SELECT 'Tuition status has been removed from admission and registrar interfaces' as message;
SELECT 'The tuition_status column remains in the database for other features' as note;

