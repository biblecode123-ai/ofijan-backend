-- Seeder for Management Exit Exam 2018
-- Department ID 6: Management || Business Administration || Business Management
-- Category  ID 5: Exit Exam

SET FOREIGN_KEY_CHECKS=0;

-- Clean up any existing record with this title
DELETE FROM questions WHERE exam_id IN (SELECT id FROM exams WHERE exam_title = 'Management Exit Exam 2018');
DELETE FROM exams WHERE exam_title = 'Management Exit Exam 2018';

-- Create the Exam record
INSERT INTO exams (exam_title, category_id, department_id, is_active, created_by, created_at, updated_at)
VALUES ('Management Exit Exam 2018', 5, 6, 1, 1, NOW(), NOW());
SET @exam_id = LAST_INSERT_ID();

-- Insert Topics
INSERT INTO topics (topic_name, created_at, updated_at) VALUES
('Strategic Management', NOW(), NOW()),
('Principles of Management', NOW(), NOW()),
('Human Resource Management', NOW(), NOW()),
('Marketing Management', NOW(), NOW()),
('Financial Management', NOW(), NOW()),
('Decision Making', NOW(), NOW())
ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);

-- =============================================
-- Questions 1-10
-- =============================================

-- Question 1
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which of the following refers to the process of getting things done, effectively and efficiently, through and with other people?', 'a', 'This is the classic definition of management. Effectiveness refers to achieving goals, while efficiency refers to doing so with minimal waste.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Management', 1), (@q_id, 'b', 'Strategy', 0), (@q_id, 'c', 'Leadership', 0), (@q_id, 'd', 'Organization', 0);

-- Question 2
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'In the SWOT analysis framework, "Opportunities" and "Threats" are considered:', 'b', 'SWOT analysis looks at internal factors (Strengths/Weaknesses) and external factors (Opportunities/Threats) arising from the market or environment.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Internal factors', 0), (@q_id, 'b', 'External factors', 1), (@q_id, 'c', 'Financial factors', 0), (@q_id, 'd', 'Personal factors', 0);

-- Question 3
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which management function involves setting goals, establishing strategies, and developing plans to coordinate activities?', 'c', 'Planning is the primary management function that defines the direction of the organization and the means to get there.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Leading', 0), (@q_id, 'b', 'Organizing', 0), (@q_id, 'c', 'Planning', 1), (@q_id, 'd', 'Controlling', 0);

-- Question 4
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'According to Henri Fayol, how many principles of management are there?', 'd', 'Henri Fayol developed 14 principles of management, including division of work, authority, and unity of command, which laid the foundation for modern management.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', '5', 0), (@q_id, 'b', '10', 0), (@q_id, 'c', '12', 0), (@q_id, 'd', '14', 1);

-- Question 5
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'A manager who has a "Theory X" view of employees believes that they:', 'a', 'Douglas McGregor''s Theory X assumes that employees are inherently lazy, dislike work, and must be coerced or closely supervised.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Dislike work and avoid responsibility', 1), (@q_id, 'b', 'Are creative and self-motivated', 0), (@q_id, 'c', 'Seek out responsibility', 0), (@q_id, 'd', 'View work as natural as play', 0);

-- Question 6
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Decision Making' LIMIT 1), 'Which decision-making condition exists when the decision-maker can estimate the probability of certain outcomes?', 'b', 'Decision-making under risk occurs when the manager has enough historical data or information to assign probabilities to various alternatives.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Certainty', 0), (@q_id, 'b', 'Risk', 1), (@q_id, 'c', 'Uncertainty', 0), (@q_id, 'd', 'Ambiguity', 0);

-- Question 7
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The "Span of Control" refers to:', 'c', 'Span of control is an organizational principle that defines the number of subordinates a manager can effectively and efficiently direct.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The geographic area a manager covers', 0), (@q_id, 'b', 'The number of hours a manager works', 0), (@q_id, 'c', 'The number of subordinates a manager directs', 1), (@q_id, 'd', 'The power a manager has over the budget', 0);

-- Question 8
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Human Resource Management' LIMIT 1), 'The process of locating, identifying, and attracting capable applicants is called:', 'a', 'Recruitment is the HRM process intended to create a pool of qualified candidates for a specific job opening.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Recruitment', 1), (@q_id, 'b', 'Selection', 0), (@q_id, 'c', 'Orientation', 0), (@q_id, 'd', 'Training', 0);

-- Question 9 (fixed typo: option c was labelled 210 in source, corrected to 209)
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which of the following is an example of a "Technical Skill" for a manager?', 'd', 'Technical skills involve specialized knowledge or expertise in a specific field, such as accounting, engineering, or computer programming.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Ability to motivate others', 0), (@q_id, 'b', 'Strategic thinking', 0), (@q_id, 'c', 'Conflict resolution', 0), (@q_id, 'd', 'Proficiency in financial software', 1);

-- Question 10
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'A visual representation of an organization''s structure, showing the hierarchy and reporting relationships, is a:', 'b', 'An organizational chart provides a clear picture of the formal authority levels and the chain of command within a company.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Flowchart', 0), (@q_id, 'b', 'Organizational chart', 1), (@q_id, 'c', 'Venn diagram', 0), (@q_id, 'd', 'Gantt chart', 0);

SET FOREIGN_KEY_CHECKS=1;
