-- Management Exit Exam 2018 - Questions 71-80 (Batch 8)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Management Exit Exam 2018' LIMIT 1);

-- Question 71
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The process of systematic change in an organization to improve its effectiveness and employee well-being is:', 'a', 'Organizational Development (OD) is a research-based strategy used to change the beliefs, attitudes, and values of an organization for better growth.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Organizational development', 1), (@q_id, 'b', 'Business process reengineering', 0), (@q_id, 'c', 'Total quality management', 0), (@q_id, 'd', 'Strategic planning', 0);

-- Question 72
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'In the "Five-Stage Model" of group development, the stage where the group is fully functional and devoted to the task is:', 'c', 'The Performing stage is characterized by high levels of loyalty, participation, and a shared focus on reaching the group’s goals.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Forming', 0), (@q_id, 'b', 'Norming', 0), (@q_id, 'c', 'Performing', 1), (@q_id, 'd', 'Adjourning', 0);

-- Question 73
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'A strategy where a company exports its goods to other countries is a form of:', 'b', 'International expansion often begins with exporting, which is the simplest way to enter a foreign market with minimal risk.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Franchising', 0), (@q_id, 'b', 'Global strategy', 1), (@q_id, 'c', 'Joint venture', 0), (@q_id, 'd', 'Licensing', 0);

-- Question 74
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which type of conflict occurs between two or more individuals due to personality clashes or different values?', 'd', 'Interpersonal conflict is a common workplace occurrence where individual differences in style or perspective lead to friction.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Intrapersonal conflict', 0), (@q_id, 'b', 'Intragroup conflict', 0), (@q_id, 'c', 'Intergroup conflict', 0), (@q_id, 'd', 'Interpersonal conflict', 1);

-- Question 75
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'A group of employees from different departments who work together on a specific task is a:', 'a', 'Cross-functional teams bring together diverse expertise from across the organization to solve complex problems or work on special projects.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Cross-functional team', 1), (@q_id, 'b', 'Self-managed team', 0), (@q_id, 'c', 'Virtual team', 0), (@q_id, 'd', 'Problem-solving team', 0);

-- Question 76
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The "Equity Theory" of motivation suggests that employees compare their job inputs and outcomes with:', 'c', 'Employees evaluate fairness by comparing their own effort/reward ratio with the ratios of "referent others" (colleagues or industry peers).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Management expectations', 0), (@q_id, 'b', 'Their own past performance', 0), (@q_id, 'c', 'The inputs and outcomes of others', 1), (@q_id, 'd', 'The legal minimum wage', 0);

-- Question 77
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Marketing Management' LIMIT 1), 'The specific blend of advertising, public relations, personal selling, and sales promotion used by a company is the:', 'b', 'The Promotion Mix (or Marketing Communications Mix) is the subset of the Marketing Mix specifically focused on communication.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Product mix', 0), (@q_id, 'b', 'Promotion mix', 1), (@q_id, 'c', 'Price mix', 0), (@q_id, 'd', 'Distribution mix', 0);

-- Question 78
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which of the following is a characteristic of a "High-Performance Team"?', 'd', 'High-performance teams are distinguished by clear goals, mutual trust, effective leadership, and a high level of technical and interpersonal skills.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Individualized work only', 0), (@q_id, 'b', 'Lack of communication', 0), (@q_id, 'c', 'High turnover rate', 0), (@q_id, 'd', 'Clear goals and mutual trust', 1);

-- Question 79
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Business Ethics' LIMIT 1), 'A formal statement of an organization’s primary values and the ethical rules it expects its employees to follow is a:', 'a', 'A Code of Ethics (or Code of Conduct) provides a tangible guide for employees to navigate ethical dilemmas in line with company values.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Code of ethics', 1), (@q_id, 'b', 'Vision statement', 0), (@q_id, 'c', 'Mission statement', 0), (@q_id, 'd', 'Operating manual', 0);

-- Question 80
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'The process of determining how an organization can get where it wants to go and what it will do to accomplish its objectives is:', 'b', 'Planning is the foundational management function that involves setting goals and determining the best course of action to achieve them.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Organizing', 0), (@q_id, 'b', 'Planning', 1), (@q_id, 'c', 'Leading', 0), (@q_id, 'd', 'Controlling', 0);

SET FOREIGN_KEY_CHECKS=1;
