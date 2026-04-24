-- Economics Exit Exam 2018 - Questions 41-50 (Batch 4)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Economics Exit Exam 2018' LIMIT 1);

-- Ensure required topics exist
INSERT INTO topics (topic_name, created_at, updated_at) VALUES 
('Development Economics', NOW(), NOW())
ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);

-- Question 41
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'The price of one country’s currency in terms of another country’s currency is the:', 'b', 'The exchange rate determines how much of one currency is needed to purchase a unit of another.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Interest rate', 0), (@q_id, 'b', 'Exchange rate', 1), (@q_id, 'c', 'Inflation rate', 0), (@q_id, 'd', 'Tax rate', 0);

-- Question 42
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'A "Flexible" or "Floating" exchange rate system is determined by:', 'a', 'In a floating system, the value of the currency is allowed to fluctuate according to the foreign exchange market based on supply and demand.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Market supply and demand', 1), (@q_id, 'b', 'Government decree', 0), (@q_id, 'c', 'The gold standard', 0), (@q_id, 'd', 'The World Bank', 0);

-- Question 43
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'When a currency’s value increases under a floating exchange rate system, it is said to:', 'c', 'Appreciation occurs when a currency becomes more valuable relative to others; depreciation is the opposite.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Devalue', 0), (@q_id, 'b', 'Depreciate', 0), (@q_id, 'c', 'Appreciate', 1), (@q_id, 'd', 'Inflate', 0);

-- Question 44
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'Which of the following would likely cause a country’s currency to appreciate?', 'd', 'Higher domestic interest rates attract foreign capital, increasing the demand for the domestic currency.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'High domestic inflation', 0), (@q_id, 'b', 'A trade deficit', 0), (@q_id, 'c', 'A decrease in political stability', 0), (@q_id, 'd', 'An increase in domestic interest rates', 1);

-- Question 45
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'The "Purchasing Power Parity" (PPP) theory suggests that in the long run:', 'b', 'PPP implies that exchange rates should adjust so that a unit of currency can buy the same amount of goods and services in any country.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Interest rates will be equal everywhere', 0), (@q_id, 'b', 'Exchange rates reflect price level differences', 1), (@q_id, 'c', 'All countries will use the same currency', 0), (@q_id, 'd', 'Trade barriers will disappear', 0);

-- Question 46
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Development Economics' LIMIT 1), '"Economic Development" differs from "Economic Growth" because it also includes:', 'a', 'While growth focuses on GDP/output, development includes qualitative changes like improved literacy, health, and reduced poverty.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Improvements in life expectancy and literacy', 1), (@q_id, 'b', 'Only increases in real GDP', 0), (@q_id, 'c', 'The accumulation of gold reserves', 0), (@q_id, 'd', 'A decrease in the labor force', 0);

-- Question 47
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Development Economics' LIMIT 1), 'The Human Development Index (HDI) is a composite measure that includes:', 'c', 'HDI tracks three dimensions: a long and healthy life (longevity), knowledge (education), and a decent standard of living (GNI per capita).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'GDP and military strength', 0), (@q_id, 'b', 'Happiness and religious freedom', 0), (@q_id, 'c', 'Life expectancy, education, and income', 1), (@q_id, 'd', 'Exports, imports, and debt', 0);

-- Question 48
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Development Economics' LIMIT 1), 'A "Vicious Cycle of Poverty" implies that:', 'b', 'Low income leads to low savings and investment, which in turn leads to low productivity and continued low income.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Wealth naturally trickles down', 0), (@q_id, 'b', 'Poverty is self-perpetuating through low investment', 1), (@q_id, 'c', 'Population growth always lowers GDP', 0), (@q_id, 'd', 'Developing countries grow faster than rich ones', 0);

-- Question 49
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'Foreign Direct Investment (FDI) occurs when:', 'd', 'FDI involves a firm or individual from one country making a physical investment (like building a factory) into business interests in another country.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Foreigners buy domestic government bonds', 0), (@q_id, 'b', 'The central bank buys foreign currency', 0), (@q_id, 'c', 'Domestic citizens send money to relatives abroad', 0), (@q_id, 'd', 'A foreign company builds a factory in the country', 1);

-- Question 50
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Macroeconomics' LIMIT 1), 'The "Capital Account" in the Balance of Payments records:', 'a', 'The capital account (often grouped with the financial account) records the net flow of investment and loans into and out of a country.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Net changes in national ownership of assets', 1), (@q_id, 'b', 'The value of exported goods', 0), (@q_id, 'c', 'Government tax revenue', 0), (@q_id, 'd', 'Consumer spending on imports', 0);

SET FOREIGN_KEY_CHECKS=1;
