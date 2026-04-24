-- Management Exit Exam 2018 - Questions 91-100 (Batch 10)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Management Exit Exam 2018' LIMIT 1);

-- Question 91
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'A system of shared values, beliefs, and norms that guide the behavior of members in an organization is:', 'a', 'Organizational culture acts as the "personality" of a company, dictating how employees interact and perform their jobs.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Organizational culture', 1), (@q_id, 'b', 'Organizational structure', 0), (@q_id, 'c', 'Organizational climate', 0), (@q_id, 'd', 'Organizational design', 0);

-- Question 92
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Operations Management' LIMIT 1), 'A production system that produces a high volume of a standardized product with a highly automated process is:', 'd', 'Continuous production (or mass production) is designed for efficiency and high output of uniform goods, like sugar or oil refining.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Job shop', 0), (@q_id, 'b', 'Batch production', 0), (@q_id, 'c', 'Project production', 0), (@q_id, 'd', 'Continuous production', 1);

-- Question 93
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Business Ethics' LIMIT 1), 'The practice of a company making a profit while also acting in a way that benefits society is:', 'b', 'Corporate Social Responsibility (CSR) involves businesses integrating social and environmental concerns into their operations.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Profit maximization', 0), (@q_id, 'b', 'Corporate social responsibility', 1), (@q_id, 'c', 'Ethical relativism', 0), (@q_id, 'd', 'Stakeholder capitalism', 0);

-- Question 94
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which of the following is a barrier to effective communication?', 'c', 'Filtering occurs when a sender manipulates information so it will be seen more favorably by the receiver, distorting the truth.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Active listening', 0), (@q_id, 'b', 'Feedback', 0), (@q_id, 'c', 'Filtering', 1), (@q_id, 'd', 'Empathy', 0);

-- Question 95
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'A strategy where a company seeks to gain a competitive advantage by being the lowest-cost producer in its industry is:', 'a', 'Cost Leadership is one of Porter’s generic strategies, focusing on efficiency and scale to underprice competitors.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Cost leadership', 1), (@q_id, 'b', 'Differentiation', 0), (@q_id, 'c', 'Focus strategy', 0), (@q_id, 'd', 'Market penetration', 0);

-- Question 96
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Marketing Management' LIMIT 1), 'The process of dividing a market into distinct groups of buyers who have different needs, characteristics, or behaviors is:', 'b', 'Market segmentation allows companies to tailor their marketing mixes to specific subsets of the total market.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Market targeting', 0), (@q_id, 'b', 'Market segmentation', 1), (@q_id, 'c', 'Market positioning', 0), (@q_id, 'd', 'Market research', 0);

-- Question 97
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Operations Management' LIMIT 1), 'A set of international standards on quality management and quality assurance is:', 'd', 'ISO 9000 is a family of standards that helps organizations ensure they meet the needs of customers and stakeholders while meeting regulatory requirements.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Six Sigma', 0), (@q_id, 'b', 'Total Quality Management', 0), (@q_id, 'c', 'Just-in-Time', 0), (@q_id, 'd', 'ISO 9000', 1);

-- Question 98
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The "Span of Control" refers to:', 'a', 'Span of control defines the number of subordinates a manager can efficiently and effectively direct.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The number of subordinates a manager can direct', 1), (@q_id, 'b', 'The number of hierarchical levels', 0), (@q_id, 'c', 'The extent of decentralization', 0), (@q_id, 'd', 'The degree of formalization', 0);

-- Question 99
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'In a SWOT analysis, "Opportunities" and "Threats" are:', 'c', 'Opportunities and Threats arise from the external environment (e.g., market trends, regulation), while Strengths and Weaknesses are internal.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Internal factors', 0), (@q_id, 'b', 'Stable factors', 0), (@q_id, 'c', 'External factors', 1), (@q_id, 'd', 'Controllable factors', 0);

-- Question 100
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which of the following is the final step in the decision-making process?', 'b', 'Evaluating the effectiveness of the decision ensures that the chosen alternative actually solved the problem it was intended to address.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Identifying the problem', 0), (@q_id, 'b', 'Evaluating the decision effectiveness', 1), (@q_id, 'c', 'Selecting an alternative', 0), (@q_id, 'd', 'Implementing the alternative', 0);

SET FOREIGN_KEY_CHECKS=1;
