-- Management Exit Exam 2018 - Questions 61-70 (Batch 7)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Management Exit Exam 2018' LIMIT 1);

-- Ensure required topics exist
INSERT INTO topics (topic_name, created_at, updated_at) VALUES 
('Entrepreneurship', NOW(), NOW()),
('Operations Management', NOW(), NOW())
ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);

-- Question 61
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Entrepreneurship' LIMIT 1), 'Individuals who use an organization’s resources to capitalize on opportunities and create new products or services within that organization are:', 'b', 'Intrapreneurs operate as entrepreneurs but within the boundaries and safety of an established corporate environment.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Entrepreneurs', 0), (@q_id, 'b', 'Intrapreneurs', 1), (@q_id, 'c', 'Venture capitalists', 0), (@q_id, 'd', 'Social entrepreneurs', 0);

-- Question 62
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which leadership theory suggests that leaders are born, not made, possessing certain innate qualities?', 'a', 'Trait Theory is one of the earliest leadership theories, focusing on personal characteristics like intelligence, integrity, and extraversion as inherent traits.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Trait theory', 1), (@q_id, 'b', 'Behavioral theory', 0), (@q_id, 'c', 'Contingency theory', 0), (@q_id, 'd', 'Path-goal theory', 0);

-- Question 63
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Marketing Management' LIMIT 1), 'The first step in the marketing research process is:', 'c', 'Defining the problem and research objectives is critical; without this, the data collected may be irrelevant or misleading.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Developing the research plan', 0), (@q_id, 'b', 'Implementing the research plan', 0), (@q_id, 'c', 'Defining the problem and objectives', 1), (@q_id, 'd', 'Interpreting findings', 0);

-- Question 64
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Operations Management' LIMIT 1), 'A set of activities that transforms inputs into outputs that create value for customers is a:', 'b', 'An operations process (or transformation process) is the core of production, converting materials and labor into finished goods.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Supply chain', 0), (@q_id, 'b', 'Operations process', 1), (@q_id, 'c', 'Value chain', 0), (@q_id, 'd', 'Distribution channel', 0);

-- Question 65
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which of the following is a characteristic of a "Transformational Leader"?', 'd', 'Transformational leaders inspire followers to transcend their own self-interests for the good of the organization and provide individualized consideration.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Focuses only on routine tasks', 0), (@q_id, 'b', 'Uses rewards to motivate', 0), (@q_id, 'c', 'Maintains the status quo', 0), (@q_id, 'd', 'Inspires followers with a vision', 1);

-- Question 66
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Marketing Management' LIMIT 1), 'Which element of the promotion mix involves building good relations with the company’s various publics by obtaining favorable publicity?', 'a', 'Public Relations (PR) focuses on maintaining a positive image and handling or heading off unfavorable rumors or events.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Public relations', 1), (@q_id, 'b', 'Direct marketing', 0), (@q_id, 'c', 'Sales promotion', 0), (@q_id, 'd', 'Personal selling', 0);

-- Question 67
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The belief that a leader’s style should be matched to the situational demands is the core of:', 'c', 'Contingency theories (like Fiedler’s model) argue that there is no single "best" way to lead; effectiveness depends on the specific situation.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Great Man theory', 0), (@q_id, 'b', 'Servant leadership', 0), (@q_id, 'c', 'Contingency theory', 1), (@q_id, 'd', 'Charismatic leadership', 0);

-- Question 68
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Entrepreneurship' LIMIT 1), 'A document that outlines a new business’s objectives, strategies, and financial forecasts is a:', 'b', 'A Business Plan serves as a roadmap for the entrepreneur and a pitch for potential investors or lenders.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Mission statement', 0), (@q_id, 'b', 'Business plan', 1), (@q_id, 'c', 'Marketing plan', 0), (@q_id, 'd', 'Operational manual', 0);

-- Question 69
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Operations Management' LIMIT 1), 'Which of the following describes the maximum possible output of a system in a given period?', 'a', 'Design Capacity represents the theoretical maximum performance level of a process or facility under ideal conditions.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Design capacity', 1), (@q_id, 'b', 'Effective capacity', 0), (@q_id, 'c', 'Utilization', 0), (@q_id, 'd', 'Efficiency', 0);

-- Question 70
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'In the context of conflict management, which style involves a high concern for self and a low concern for others?', 'd', 'The "Competing" (or forcing) style seeks to satisfy one’s own interests regardless of the impact on the other party.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Collaborating', 0), (@q_id, 'b', 'Avoiding', 0), (@q_id, 'c', 'Accommodating', 0), (@q_id, 'd', 'Competing', 1);

SET FOREIGN_KEY_CHECKS=1;
