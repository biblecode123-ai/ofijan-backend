-- Economics Exit Exam 2018 - Questions 1-20 (Batch 1)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Economics Exit Exam 2018' LIMIT 1);

-- Ensure required topics exist
INSERT INTO topics (topic_name, created_at, updated_at) VALUES 
('Microeconomics', NOW(), NOW()),
('Macroeconomics', NOW(), NOW())
ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);

-- Question 1
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'The law of demand states that, ceteris paribus, as the price of a good increases:', 'a', 'The law of demand establishes an inverse relationship between price and quantity demanded; as price goes up, consumers buy less.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Quantity demanded decreases', 1), (@q_id, 'b', 'Quantity demanded increases', 0), (@q_id, 'c', 'Demand shifts to the right', 0), (@q_id, 'd', 'Demand shifts to the left', 0);

-- Question 2
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'A movement along the demand curve is caused by a change in:', 'd', 'Only a change in the price of the good itself causes a movement along the curve. Changes in other factors (like income) shift the entire curve.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Consumer income', 0), (@q_id, 'b', 'Tastes and preferences', 0), (@q_id, 'c', 'Prices of related goods', 0), (@q_id, 'd', 'The price of the good itself', 1);

-- Question 3
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'If the price elasticity of demand is greater than 1, the demand is said to be:', 'b', 'Demand is elastic when the percentage change in quantity demanded is greater than the percentage change in price (E > 1).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Inelastic', 0), (@q_id, 'b', 'Elastic', 1), (@q_id, 'c', 'Unit elastic', 0), (@q_id, 'd', 'Perfectly inelastic', 0);

-- Question 4
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'The "Law of Diminishing Marginal Utility" suggests that as consumption of a good increases:', 'c', 'Each additional unit of a good consumed provides less additional satisfaction (utility) than the previous unit.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Total utility decreases', 0), (@q_id, 'b', 'Total utility remains constant', 0), (@q_id, 'c', 'Additional satisfaction from the next unit falls', 1), (@q_id, 'd', 'The consumer becomes wealthier', 0);

-- Question 5
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'In a perfectly competitive market, the firm is a "price taker" because:', 'a', 'There are so many buyers and sellers that no individual firm has the market power to influence the prevailing market price.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The firm faces a horizontal demand curve', 1), (@q_id, 'b', 'The firm can set any price it wants', 0), (@q_id, 'c', 'There are high barriers to entry', 0), (@q_id, 'd', 'Products are highly differentiated', 0);

-- Question 6
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'Which of the following defines "Marginal Revenue" (MR)?', 'b', 'Marginal Revenue is the change in total revenue resulting from the sale of one additional unit of output.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Total Revenue divided by Quantity', 0), (@q_id, 'b', 'Change in Total Revenue / Change in Quantity', 1), (@q_id, 'c', 'Price multiplied by Quantity', 0), (@q_id, 'd', 'Total Profit minus Total Cost', 0);

-- Question 7
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'The point where the supply and demand curves intersect is known as:', 'd', 'Equilibrium is the market state where the quantity demanded by consumers exactly matches the quantity supplied by producers.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Scarcity', 0), (@q_id, 'b', 'Surplus', 0), (@q_id, 'c', 'Shortage', 0), (@q_id, 'd', 'Equilibrium', 1);

-- Question 8
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'A "Price Ceiling" set below the equilibrium price typically leads to:', 'b', 'When a price is legally capped below equilibrium, quantity demanded exceeds quantity supplied, resulting in a persistent shortage.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A market surplus', 0), (@q_id, 'b', 'A market shortage', 1), (@q_id, 'c', 'No change in the market', 0), (@q_id, 'd', 'An increase in supply', 0);

-- Question 9
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'Two goods are considered "Substitutes" if an increase in the price of one leads to:', 'a', 'If the price of Coffee rises, consumers switch to Tea, causing the demand for Tea to increase.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'An increase in demand for the other', 1), (@q_id, 'b', 'A decrease in demand for the other', 0), (@q_id, 'c', 'No change in the demand for the other', 0), (@q_id, 'd', 'The other good becoming a luxury', 0);

-- Question 10
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'What is the primary objective of a rational consumer?', 'c', 'Utility maximization is the core assumption in consumer theory—allocating limited income to achieve the highest possible level of satisfaction.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Minimizing total consumption', 0), (@q_id, 'b', 'Maximizing total revenue', 0), (@q_id, 'c', 'Maximizing total utility', 1), (@q_id, 'd', 'Equating marginal cost to price', 0);

-- Question 11
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'The total market value of all final goods and services produced within a country in a given period is:', 'b', 'Gross Domestic Product (GDP) measures the value of production within a country’s borders, regardless of the nationality of the producers.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Gross National Product', 0), (@q_id, 'b', 'Gross Domestic Product', 1), (@q_id, 'c', 'Net National Product', 0), (@q_id, 'd', 'Personal Income', 0);

-- Question 12
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'Which of the following is excluded from the calculation of GDP?', 'd', 'GDP only includes final goods to avoid double-counting. Intermediate goods (like flour used to make bread) are excluded.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Exported services', 0), (@q_id, 'b', 'Government salaries', 0), (@q_id, 'c', 'New residential housing', 0), (@q_id, 'd', 'Intermediate goods', 1);

-- Question 13
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'The formula for GDP using the expenditure approach is:', 'a', 'GDP (Y) is the sum of Consumption (C), Investment (I), Government Purchases (G), and Net Exports (NX).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'C + I + G + (X - M)', 1), (@q_id, 'b', 'C + S + T', 0), (@q_id, 'c', 'Wages + Rent + Interest + Profit', 0), (@q_id, 'd', 'C + I + G + M', 0);

-- Question 14
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), '"Real GDP" differs from "Nominal GDP" because it is adjusted for:', 'c', 'Real GDP uses constant base-year prices to measure the actual volume of production, removing the effects of inflation.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Population growth', 0), (@q_id, 'b', 'Foreign exchange rates', 0), (@q_id, 'c', 'Changes in the price level (inflation)', 1), (@q_id, 'd', 'Depreciation', 0);

-- Question 15
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'The "GDP Deflator" is a measure used to track:', 'b', 'The GDP deflator is a price index that reflects the overall price level of all goods and services produced domestically.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Unemployment', 0), (@q_id, 'b', 'Inflation', 1), (@q_id, 'c', 'Interest rates', 0), (@q_id, 'd', 'Tax rates', 0);

-- Question 16
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'The Consumer Price Index (CPI) is primarily used to measure:', 'a', 'CPI tracks the change in the cost of a fixed basket of goods and services typically purchased by a representative consumer.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Inflation', 1), (@q_id, 'b', 'Economic growth', 0), (@q_id, 'c', 'Income inequality', 0), (@q_id, 'd', 'Budget deficits', 0);

-- Question 17
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'A period of declining real GDP, typically lasting at least two consecutive quarters, is called a:', 'c', 'A recession is characterized by a significant decline in economic activity across the economy, visible in real GDP, income, and employment.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Expansion', 0), (@q_id, 'b', 'Trough', 0), (@q_id, 'c', 'Recession', 1), (@q_id, 'd', 'Peak', 0);

-- Question 18
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'The "Unemployment Rate" is calculated as the percentage of:', 'b', 'The unemployment rate is the number of unemployed people divided by the total Labor Force (employed + unemployed).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The total population', 0), (@q_id, 'b', 'The labor force', 1), (@q_id, 'c', 'Adults over 18', 0), (@q_id, 'd', 'Employed workers', 0);

-- Question 19
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'Unemployment caused by the time workers spend searching for the right job is:', 'a', 'Frictional unemployment is short-term and occurs naturally as people move between jobs or enter the labor market.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Frictional unemployment', 1), (@q_id, 'b', 'Structural unemployment', 0), (@q_id, 'c', 'Cyclical unemployment', 0), (@q_id, 'd', 'Seasonal unemployment', 0);

-- Question 20
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'Inflation that is driven by an increase in the cost of production (like oil prices) is called:', 'd', 'Cost-push inflation occurs when the overall price level rises due to increases in the cost of wages and raw materials.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Demand-pull inflation', 0), (@q_id, 'b', 'Hyperinflation', 0), (@q_id, 'c', 'Deflation', 0), (@q_id, 'd', 'Cost-push inflation', 1);

SET FOREIGN_KEY_CHECKS=1;
