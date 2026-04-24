-- Management Exit Exam 2018 - Questions 81-90 (Batch 9)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Management Exit Exam 2018' LIMIT 1);

-- Question 81
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Operations Management' LIMIT 1), 'The inventory management technique that determines the optimal order quantity to minimize total inventory costs is:', 'c', 'The Economic Order Quantity (EOQ) model balances holding costs and ordering costs to find the most cost-effective amount to purchase.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'ABC analysis', 0), (@q_id, 'b', 'Just-in-time', 0), (@q_id, 'c', 'Economic order quantity (EOQ)', 1), (@q_id, 'd', 'Safety stock', 0);

-- Question 82
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'A decision-making technique where group members are physically present but operate independently to generate ideas is:', 'b', 'The Nominal Group Technique (NGT) restricts initial discussion to allow individual thinking before sharing ideas with the group.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Brainstorming', 0), (@q_id, 'b', 'Nominal group technique', 1), (@q_id, 'c', 'Delphi technique', 0), (@q_id, 'd', 'Electronic meeting', 0);

-- Question 83
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'A government tax on imported goods is known as a:', 'a', 'Tariffs are used to protect domestic industries by making imported goods more expensive for consumers.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Tariff', 1), (@q_id, 'b', 'Quota', 0), (@q_id, 'c', 'Embargo', 0), (@q_id, 'd', 'Subsidy', 0);

-- Question 84
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'According to Maslow’s Hierarchy of Needs, which need refers to the desire for self-fulfillment and reaching one’s full potential?', 'd', 'Self-actualization is the highest level of Maslow’s pyramid, occurring only after more basic physiological and social needs are met.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Esteem need', 0), (@q_id, 'b', 'Social need', 0), (@q_id, 'c', 'Safety need', 0), (@q_id, 'd', 'Self-actualization need', 1);

-- Question 85
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Operations Management' LIMIT 1), 'A graphical tool used to plan and schedule complex projects by showing the relationships between tasks is:', 'c', 'The Program Evaluation and Review Technique (PERT) or a Gantt chart helps managers visualize task sequences and dependencies.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Histogram', 0), (@q_id, 'b', 'Control chart', 0), (@q_id, 'c', 'PERT chart', 1), (@q_id, 'd', 'Pareto diagram', 0);

-- Question 86
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The process of monitoring activities to ensure they are being accomplished as planned and correcting any significant deviations is:', 'b', 'Controlling is the management function that closes the loop by comparing actual performance against established goals.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Planning', 0), (@q_id, 'b', 'Controlling', 1), (@q_id, 'c', 'Leading', 0), (@q_id, 'd', 'Organizing', 0);

-- Question 87
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'When a company owns and operates its own production facilities in a foreign country, it is engaged in:', 'a', 'Direct Investment (or Foreign Direct Investment) represents the highest level of commitment and risk in international business.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Direct investment', 1), (@q_id, 'b', 'Exporting', 0), (@q_id, 'c', 'Licensing', 0), (@q_id, 'd', 'Franchising', 0);

-- Question 88
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which of the following refers to a person’s belief that they are capable of performing a specific task?', 'd', 'Self-efficacy is a core concept in motivation and performance, influencing how much effort a person will put into a task.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Self-esteem', 0), (@q_id, 'b', 'Locus of control', 0), (@q_id, 'c', 'Machiavellianism', 0), (@q_id, 'd', 'Self-efficacy', 1);

-- Question 89
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Marketing Management' LIMIT 1), 'The set of all actual and potential buyers of a product or service is a:', 'b', 'In marketing, a Market consists of individuals or organizations with the desire and the ability to buy a specific offering.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Population', 0), (@q_id, 'b', 'Market', 1), (@q_id, 'c', 'Demographic', 0), (@q_id, 'd', 'Segment', 0);

-- Question 90
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which conflict-handling style is characterized by a "win-win" approach where both parties work to find a mutually satisfying solution?', 'c', 'The Collaborating style involves open communication and searching for a solution that addresses the concerns of all involved.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Compromising', 0), (@q_id, 'b', 'Avoiding', 0), (@q_id, 'c', 'Collaborating', 1), (@q_id, 'd', 'Accommodating', 0);

SET FOREIGN_KEY_CHECKS=1;
