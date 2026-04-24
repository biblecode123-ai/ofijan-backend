-- Management Exit Exam 2018 - Questions 21-30 (Batch 3)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Management Exit Exam 2018' LIMIT 1);

-- Question 21
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'In the communication process, the conversion of a message into a symbolic form is known as:', 'b', 'Encoding is the process where the sender translates thoughts or information into a form (words, symbols, gestures) that can be transmitted.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Decoding', 0), (@q_id, 'b', 'Encoding', 1), (@q_id, 'c', 'Feedback', 0), (@q_id, 'd', 'Transmission', 0);

-- Question 22
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which of the following is a barrier to effective communication?', 'd', 'Filtering occurs when a sender manipulates information so that it will be seen more favorably by the receiver, distorting the truth.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Clear feedback', 0), (@q_id, 'b', 'Active listening', 0), (@q_id, 'c', 'Logical reasoning', 0), (@q_id, 'd', 'Filtering', 1);

-- Question 23
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'A system of shared meaning and beliefs held by organizational members that determines how they act is:', 'a', 'Organizational culture acts as the "personality" of the company, guiding employee behavior and decision-making.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Organizational culture', 1), (@q_id, 'b', 'Organizational structure', 0), (@q_id, 'c', 'Organizational design', 0), (@q_id, 'd', 'Organizational chart', 0);

-- Question 24
INSERT INTO topics (topic_name, created_at, updated_at) VALUES ('Business Ethics', NOW(), NOW()) ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Business Ethics' LIMIT 1), 'Which of the following refers to the principles, values, and beliefs that define right and wrong behavior?', 'c', 'Ethics in a business context provides the framework for determining what constitutes acceptable conduct for individuals and the organization.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Legal rules', 0), (@q_id, 'b', 'Social norms', 0), (@q_id, 'c', 'Ethics', 1), (@q_id, 'd', 'Protocol', 0);

-- Question 25
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Business Ethics' LIMIT 1), 'An organization’s obligation, beyond that required by law and economics, to pursue long-term goals that are good for society is:', 'b', 'Corporate Social Responsibility (CSR) reflects a company’s commitment to social and environmental well-being alongside profit-seeking.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Social obligation', 0), (@q_id, 'b', 'Social responsibility', 1), (@q_id, 'c', 'Social screening', 0), (@q_id, 'd', 'Ethical mandate', 0);

-- Question 26
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Marketing Management' LIMIT 1), 'The set of controllable tactical marketing tools—product, price, place, and promotion—is called the:', 'a', 'The Marketing Mix (or the 4 Ps) represents the primary tools managers use to influence the demand for their products.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Marketing mix', 1), (@q_id, 'b', 'Market segment', 0), (@q_id, 'c', 'Marketing strategy', 0), (@q_id, 'd', 'Marketing research', 0);

-- Question 27
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Marketing Management' LIMIT 1), 'Dividing a market into distinct groups of buyers who have different needs, characteristics, or behaviors is:', 'c', 'Market Segmentation allows companies to tailor their marketing efforts to specific subgroups rather than trying to appeal to the entire market at once.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Market targeting', 0), (@q_id, 'b', 'Market positioning', 0), (@q_id, 'c', 'Market segmentation', 1), (@q_id, 'd', 'Market penetration', 0);

-- Question 28
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Marketing Management' LIMIT 1), 'Which stage of the Product Life Cycle (PLC) is characterized by rapid market acceptance and increasing profits?', 'b', 'The Growth stage is where sales rise quickly as more customers become aware of the product and competitors begin to enter the market.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Introduction', 0), (@q_id, 'b', 'Growth', 1), (@q_id, 'c', 'Maturity', 0), (@q_id, 'd', 'Decline', 0);

-- Question 29
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Financial Management' LIMIT 1), 'The financial statement that reports a company’s assets, liabilities, and equity at a specific point in time is the:', 'd', 'The Balance Sheet provides a snapshot of a company’s financial position, following the equation: Assets = Liabilities + Equity.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Income statement', 0), (@q_id, 'b', 'Cash flow statement', 0), (@q_id, 'c', 'Retained earnings statement', 0), (@q_id, 'd', 'Balance sheet', 1);

-- Question 30
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Human Resource Management' LIMIT 1), 'The process of introducing a new employee to their job and the organization is known as:', 'a', 'Orientation (or onboarding) helps new hires adjust to the social and performance aspects of their new jobs quickly and smoothly.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Orientation', 1), (@q_id, 'b', 'Selection', 0), (@q_id, 'c', 'Recruitment', 0), (@q_id, 'd', 'Job analysis', 0);

SET FOREIGN_KEY_CHECKS=1;
