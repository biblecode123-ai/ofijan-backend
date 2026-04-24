-- Management Exit Exam 2018 - Questions 51-60 (Batch 6)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Management Exit Exam 2018' LIMIT 1);

-- Question 51
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Decision Making' LIMIT 1), 'A philosophy of management that is driven by customer needs and expectations and focuses on continuous improvement is:', 'c', 'Total Quality Management (TQM) is a long-term approach to organizational success through customer satisfaction and iterative process improvements.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Just-in-time', 0), (@q_id, 'b', 'Six Sigma', 0), (@q_id, 'c', 'Total Quality Management (TQM)', 1), (@q_id, 'd', 'Lean production', 0);

-- Question 52
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The type of communication that flows from a manager to subordinates is known as:', 'a', 'Downward communication is used by leaders to assign goals, provide job instructions, and inform employees about policies.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Downward communication', 1), (@q_id, 'b', 'Upward communication', 0), (@q_id, 'c', 'Horizontal communication', 0), (@q_id, 'd', 'Diagonal communication', 0);

-- Question 53
INSERT INTO topics (topic_name, created_at, updated_at) VALUES ('Organizational Behavior', NOW(), NOW()) ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Organizational Behavior' LIMIT 1), 'Which of the following is a primary characteristic of a "Learning Organization"?', 'b', 'Learning organizations are characterized by a shared vision and the capacity to continuously adapt and change through collective knowledge.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Rigid hierarchy', 0), (@q_id, 'b', 'Capacity to learn and adapt', 1), (@q_id, 'c', 'Focus on individual goals only', 0), (@q_id, 'd', 'Resistance to new ideas', 0);

-- Question 54
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'According to the "Three-Step Change Model" by Kurt Lewin, the first step in the change process is:', 'd', 'Unfreezing involves preparing the organization to accept that change is necessary, breaking down the existing status quo.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Changing', 0), (@q_id, 'b', 'Refreezing', 0), (@q_id, 'c', 'Stabilizing', 0), (@q_id, 'd', 'Unfreezing', 1);

-- Question 55
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Organizational Behavior' LIMIT 1), 'The study of how people act at work is known as:', 'a', 'Organizational Behavior (OB) focuses on understanding, predicting, and influencing human behavior within the workplace.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Organizational behavior', 1), (@q_id, 'b', 'Human resource management', 0), (@q_id, 'c', 'Strategic management', 0), (@q_id, 'd', 'Operations management', 0);

-- Question 56
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Organizational Behavior' LIMIT 1), 'In the context of the Hawthorne Studies, the "Hawthorne Effect" refers to:', 'c', 'The Hawthorne Effect suggests that individuals modify or improve their behavior simply because they know they are being observed.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Increased light leads to higher productivity', 0), (@q_id, 'b', 'Money is the only motivator', 0), (@q_id, 'c', 'Behavior changes when observed', 1), (@q_id, 'd', 'Groups always perform better than individuals', 0);

-- Question 57
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'Which of the following is an example of an "Organic" organizational structure?', 'b', 'Organic structures are highly adaptive, loose, and flexible, with decentralized authority and low formalization.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Mechanistic structure', 0), (@q_id, 'b', 'Network structure', 1), (@q_id, 'c', 'Bureaucracy', 0), (@q_id, 'd', 'Hierarchical structure', 0);

-- Question 58
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'A person who acts as a catalyst and assumes the responsibility for managing the change process is a:', 'a', 'A change agent can be a manager, an internal employee, or an outside consultant who initiates and manages transformation.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Change agent', 1), (@q_id, 'b', 'Transactional leader', 0), (@q_id, 'c', 'Lobbyist', 0), (@q_id, 'd', 'Stakeholder', 0);

-- Question 59
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which of the following refers to the number of levels in an organization’s hierarchy?', 'd', 'Vertical complexity (or scalar chain depth) refers to the number of hierarchical layers from top management down to frontline employees.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Span of control', 0), (@q_id, 'b', 'Centralization', 0), (@q_id, 'c', 'Formalization', 0), (@q_id, 'd', 'Chain of command', 1);

-- Question 60
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Human Resource Management' LIMIT 1), 'The process of determining the relative worth of various jobs within an organization is:', 'c', 'Job evaluation is used to establish a fair pay structure by comparing the value of different roles based on skill, effort, and responsibility.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Job analysis', 0), (@q_id, 'b', 'Job description', 0), (@q_id, 'c', 'Job evaluation', 1), (@q_id, 'd', 'Job specification', 0);

SET FOREIGN_KEY_CHECKS=1;
