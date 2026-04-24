-- Economics Exit Exam 2018 - Questions 31-40 (Batch 3)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Economics Exit Exam 2018' LIMIT 1);
SET @topic_id = (SELECT id FROM topics WHERE topic_name = 'Macroeconomics' LIMIT 1);

-- Question 31
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'Fiscal policy refers to changes in:', 'c', 'Fiscal policy involves the use of government spending and taxation to influence the level of aggregate demand in the economy.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The money supply and interest rates', 0), (@q_id, 'b', 'Foreign exchange rates', 0), (@q_id, 'c', 'Government spending and taxes', 1), (@q_id, 'd', 'The number of banks in the country', 0);

-- Question 32
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'If the government increases spending without increasing taxes, it is likely to result in a:', 'b', 'When government spending (G) exceeds tax revenue (T), the result is a budget deficit, which must be financed by borrowing.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Budget surplus', 0), (@q_id, 'b', 'Budget deficit', 1), (@q_id, 'c', 'Trade surplus', 0), (@q_id, 'd', 'Balanced budget', 0);

-- Question 33
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'Which of the following acts as an "Automatic Stabilizer" in the economy?', 'a', 'Automatic stabilizers, like progressive income taxes and unemployment benefits, naturally offset fluctuations in economic activity without needing new legislation.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Progressive income taxes', 1), (@q_id, 'b', 'Open market operations', 0), (@q_id, 'c', 'Military spending', 0), (@q_id, 'd', 'The discount rate', 0);

-- Question 34
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The "Aggregate Demand" curve slopes downward because of the:', 'd', 'The downward slope is explained by the wealth effect (lower prices increase purchasing power), the interest rate effect, and the exchange rate effect.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Substitution effect', 0), (@q_id, 'b', 'Income effect', 0), (@q_id, 'c', 'Giffen good effect', 0), (@q_id, 'd', 'Wealth effect', 1);

-- Question 35
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'A "Stagflation" is characterized by:', 'b', 'Stagflation occurs when the economy experiences stagnant growth (high unemployment) and high inflation simultaneously, often due to a supply shock.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Low inflation and low unemployment', 0), (@q_id, 'b', 'High inflation and high unemployment', 1), (@q_id, 'c', 'High growth and low inflation', 0), (@q_id, 'd', 'Deflation and high growth', 0);

-- Question 36
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The "Long-Run Aggregate Supply" (LRAS) curve is vertical because:', 'c', 'In the long run, an economys production (potential GDP) is determined by its resources and technology, not by the overall price level.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Prices are sticky', 0), (@q_id, 'b', 'The multiplier is zero', 0), (@q_id, 'c', 'Output is at potential GDP', 1), (@q_id, 'd', 'Labor supply is infinite', 0);

-- Question 37
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'An "Absolute Advantage" in trade occurs when a country can:', 'a', 'Absolute advantage is the ability to produce more of a good or service using the same amount of resources as another country.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Produce more output with fewer inputs', 1), (@q_id, 'b', 'Produce at a lower opportunity cost', 0), (@q_id, 'c', 'Export more than it imports', 0), (@q_id, 'd', 'Control the global price of a good', 0);

-- Question 38
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'According to the theory of "Comparative Advantage," countries should specialize in goods for which they have:', 'b', 'Comparative advantage is based on having the lowest opportunity cost; trade allows both parties to consume outside their production possibility frontiers.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The highest absolute advantage', 0), (@q_id, 'b', 'The lowest opportunity cost', 1), (@q_id, 'c', 'The most natural resources', 0), (@q_id, 'd', 'The largest population', 0);

-- Question 39
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'A "Tariff" is defined as a:', 'c', 'A tariff is a tax imposed specifically on imported goods to protect domestic industries or generate government revenue.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Limit on the quantity of imports', 0), (@q_id, 'b', 'Subsidy for exporters', 0), (@q_id, 'c', 'Tax on imported goods', 1), (@q_id, 'd', 'Ban on trading with a specific country', 0);

-- Question 40
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The "Balance of Trade" is the difference between:', 'd', 'The balance of trade is the value of a nation’s exports of goods minus the value of its imports of goods.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Government revenue and spending', 0), (@q_id, 'b', 'Capital inflows and outflows', 0), (@q_id, 'c', 'The birth rate and death rate', 0), (@q_id, 'd', 'Exports and imports', 1);

SET FOREIGN_KEY_CHECKS=1;
