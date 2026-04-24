-- Management Exit Exam 2018 - Questions 41-50 (Batch 5)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Management Exit Exam 2018' LIMIT 1);

-- Question 41
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Human Resource Management' LIMIT 1), 'Which of the following refers to the process of choosing the best candidate from a pool of qualified applicants?', 'b', 'While recruitment creates the pool, selection is the specific process of evaluating candidates to decide who is best suited for the role.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Recruitment', 0), (@q_id, 'b', 'Selection', 1), (@q_id, 'c', 'Orientation', 0), (@q_id, 'd', 'Training', 0);

-- Question 42
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The ability to influence a group toward the achievement of a vision or set of goals is:', 'a', 'Leadership is defined by the capacity to inspire and guide others toward a shared objective, distinct from formal management authority.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Leadership', 1), (@q_id, 'b', 'Power', 0), (@q_id, 'c', 'Motivation', 0), (@q_id, 'd', 'Control', 0);

-- Question 43
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'According to the Big Five Model of personality, a person who is good-natured, cooperative, and trusting is high in:', 'c', 'Agreeableness measures an individual’s tendency to be compassionate and cooperative rather than suspicious and antagonistic.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Extraversion', 0), (@q_id, 'b', 'Conscientiousness', 0), (@q_id, 'c', 'Agreeableness', 1), (@q_id, 'd', 'Openness to experience', 0);

-- Question 44
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'A strategy that involves expanding a company’s business into different industries is:', 'd', 'Diversification is a corporate strategy to enter new markets or industries that are distinct from the company’s current operations.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Market penetration', 0), (@q_id, 'b', 'Market development', 0), (@q_id, 'c', 'Product development', 0), (@q_id, 'd', 'Diversification', 1);

-- Question 45
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Human Resource Management' LIMIT 1), 'Which of the following is a systematic study of the tasks, duties, and responsibilities of a job?', 'b', 'Job analysis provides the foundation for job descriptions and specifications by detailing exactly what a role entails.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Job specification', 0), (@q_id, 'b', 'Job analysis', 1), (@q_id, 'c', 'Job description', 0), (@q_id, 'd', 'Job evaluation', 0);

-- Question 46
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The tendency for individuals to expend less effort when working collectively than when working individually is:', 'a', 'Social loafing often occurs in larger groups where individual accountability is low, leading members to "ride" on the efforts of others.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Social loafing', 1), (@q_id, 'b', 'Groupthink', 0), (@q_id, 'c', 'Group shift', 0), (@q_id, 'd', 'Synergy', 0);

-- Question 47
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Business Ethics' LIMIT 1), 'The "Utilitarian" view of ethics suggests that moral decisions should be based on:', 'c', 'Utilitarianism focuses on outcomes, suggesting that the most ethical choice is the one that provides the greatest good for the greatest number.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Individual rights', 0), (@q_id, 'b', 'Justice and fairness', 0), (@q_id, 'c', 'Providing the greatest good for the greatest number', 1), (@q_id, 'd', 'Cultural norms', 0);

-- Question 48
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which leadership style involves a leader who provides very little direction and allows group members to make their own decisions?', 'd', 'Laissez-faire (French for "let do") is a hands-off leadership style that grants complete freedom to subordinates.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Democratic', 0), (@q_id, 'b', 'Autocratic', 0), (@q_id, 'c', 'Transactional', 0), (@q_id, 'd', 'Laissez-faire', 1);

-- Question 49
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'In the context of organizational behavior, "Perception" is:', 'b', 'Perception is the process by which individuals organize and interpret sensory impressions to give meaning to their environment.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Objective reality', 0), (@q_id, 'b', 'The process of interpreting sensory impressions', 1), (@q_id, 'c', 'A fixed biological response', 0), (@q_id, 'd', 'Innate intelligence', 0);

-- Question 50
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'The "BCG Matrix" classifies products based on which two criteria?', 'a', 'The Boston Consulting Group matrix evaluates products using Relative Market Share and Market Growth Rate (Stars, Cash Cows, Dogs, Question Marks).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Market growth rate and market share', 1), (@q_id, 'b', 'Product quality and price', 0), (@q_id, 'c', 'Consumer demand and supply', 0), (@q_id, 'd', 'Competitive rivalry and threat of entry', 0);

SET FOREIGN_KEY_CHECKS=1;
