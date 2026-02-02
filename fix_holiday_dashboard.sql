-- Fix "Holiday this Week" on new server dashboard
-- Run this on your NEW server database (e.g. aatapaha_saashrm) in MySQL/phpMyAdmin

-- 1) Add company_id to holiday_details if it doesn't exist (app expects it)
ALTER TABLE holiday_details ADD COLUMN company_id INT(10) UNSIGNED NULL DEFAULT 1 AFTER comment;

-- 2) Set company_id for existing row (use your actual company_id, usually 1)
UPDATE holiday_details SET company_id = 1 WHERE company_id IS NULL;

-- 3) Add Republic Day (Mon 26 Jan 2026) for company_id = 1
--    Change 1 to your company_id if different
INSERT INTO holiday_details (holiday_id, from_date, to_date, comment, company_id, created_at, updated_at)
VALUES (18, '2026-01-26', '2026-01-26', 'Republic Day', 1, NOW(), NOW());

-- If holiday_id 18 doesn't exist in your holiday table, use an existing one or add:
-- INSERT INTO holiday (holiday_name, created_at, updated_at) VALUES ('Republic Day', NOW(), NOW());
-- Then use the new holiday_id in the INSERT above.
