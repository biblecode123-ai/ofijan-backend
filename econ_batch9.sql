-- Economics Exit Exam 2018 - Questions 91-100 (Batch 9)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Economics Exit Exam 2018' LIMIT 1);

-- Ensure required topics exist
INSERT INTO topics (topic_name, created_at, updated_at) VALUES 
('History of Economic Thought', NOW(), NOW())
ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);

-- Question 91
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'The demand for labor is considered a "Derived Demand" because it depends on:', 'b', 'Firms do not hire labor for its own sake, but because of the demand for the goods and services that labor helps produce.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The supply of capital', 0), (@q_id, 'b', 'The demand for the final product', 1), (@q_id, 'c', 'The minimum wage laws', 0), (@q_id, 'd', 'The interest rate', 0);

-- Question 92
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'The "Value of Marginal Product of Labor" (VMPL) is calculated as:', 'c', 'VMPL is the marginal product of labor multiplied by the market price of the output (VMPL = MPL x P).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Total Revenue / Total Labor', 0), (@q_id, 'b', 'Marginal Cost x Price', 0), (@q_id, 'c', 'Marginal Product of Labor x Price', 1), (@q_id, 'd', 'Wage / Price', 0);

-- Question 93
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'A profit-maximizing firm will hire workers up to the point where the wage rate equals:', 'a', 'A firm hiring in a competitive labor market will hire until the cost of the last worker (wage) equals the revenue that worker generates (VMPL).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Value of Marginal Product of Labor (VMPL)', 1), (@q_id, 'b', 'Total Cost of production', 0), (@q_id, 'c', 'Average Fixed Cost', 0), (@q_id, 'd', 'The price of the good', 0);

-- Question 94
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='History of Economic Thought' LIMIT 1), 'Which economic school of thought emphasizes that "Supply creates its own demand"?', 'd', 'This is known as Say’s Law, a pillar of Classical Economics, suggesting that production is the source of demand.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Keynesian', 0), (@q_id, 'b', 'Marxist', 0), (@q_id, 'c', 'Mercantilist', 0), (@q_id, 'd', 'Classical', 1);

-- Question 95
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='History of Economic Thought' LIMIT 1), 'Keynesian economics argues that the main cause of the Great Depression was:', 'b', 'Keynesians believe that inadequate aggregate demand (spending) leads to prolonged periods of high unemployment.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'High taxes on the rich', 0), (@q_id, 'b', 'Insufficient aggregate demand', 1), (@q_id, 'c', 'Too much government intervention', 0), (@q_id, 'd', 'A shortage of labor', 0);

-- Question 96
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='History of Economic Thought' LIMIT 1), 'The "Monetarist" school, led by Milton Friedman, argues that inflation is always:', 'c', 'Monetarists believe inflation is primarily caused by an excessive growth in the money supply relative to the economy’s output.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A psychological phenomenon', 0), (@q_id, 'b', 'Caused by high interest rates', 0), (@q_id, 'c', 'A monetary phenomenon', 1), (@q_id, 'd', 'Good for economic stability', 0);

-- Question 97
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Development Economics' LIMIT 1), 'In the "Harrod-Domar Model," economic growth depends on:', 'a', 'This model highlights the relationship between the level of savings and the capital-output ratio as the primary drivers of growth.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Savings and capital accumulation', 1), (@q_id, 'b', 'Foreign aid only', 0), (@q_id, 'c', 'Population growth only', 0), (@q_id, 'd', 'Military spending', 0);

-- Question 98
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Development Economics' LIMIT 1), 'The "Dual Economy" model typically describes a developing country with:', 'b', 'A dual economy features a modern industrial sector coexisting with a traditional, often subsistence-based, agricultural sector.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Two different types of government', 0), (@q_id, 'b', 'A modern and a traditional sector', 1), (@q_id, 'c', 'Equal income distribution', 0), (@q_id, 'd', 'High exports and high imports', 0);

-- Question 99
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Development Economics' LIMIT 1), '"Brain Drain" refers to:', 'd', 'Brain drain is the emigration of highly trained or intelligent people from a particular country (usually developing) to another.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Improvement in education systems', 0), (@q_id, 'b', 'Importing foreign labor', 0), (@q_id, 'c', 'Mental health crises in cities', 0), (@q_id, 'd', 'Loss of skilled human capital to other countries', 1);

-- Question 100
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Development Economics' LIMIT 1), 'The "Sustainable Development Goals" (SDGs) aim to be achieved by the year:', 'c', 'The United Nations established the 17 SDGs in 2015 with a target date of 2030.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', '2020', 0), (@q_id, 'b', '2025', 0), (@q_id, 'c', '2030', 1), (@q_id, 'd', '2050', 0);

SET FOREIGN_KEY_CHECKS=1;
