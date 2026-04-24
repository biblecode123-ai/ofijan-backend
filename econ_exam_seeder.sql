-- Economics Exit Exam 2018 Initialization
SET FOREIGN_KEY_CHECKS=0;

-- 1. Create the Exam Record
INSERT INTO exams (exam_title, description, department_id, category_id, total_time, is_active, created_by, created_at, updated_at)
VALUES (
    'Economics Exit Exam 2018',
    'Official Economics Exit Examination for 2018 graduating class.',
    10, -- Economics Department ID
    (SELECT id FROM exam_categories WHERE name = 'Exit Exam' LIMIT 1),
    120,
    1,
    1,
    NOW(),
    NOW()
) ON DUPLICATE KEY UPDATE exam_title=VALUES(exam_title);

-- Reset FK checks just in case
SET FOREIGN_KEY_CHECKS=1;
