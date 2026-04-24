-- Economics Exit Exam 2018 - Questions 21-30 (Batch 2)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Economics Exit Exam 2018' LIMIT 1);
SET @topic_id = (SELECT id FROM topics WHERE topic_name = 'Macroeconomics' LIMIT 1);

-- Question 21
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'Which of the following is considered a primary function of money?', 'a', 'Money serves three main functions: a medium of exchange, a unit of account, and a store of value.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Medium of exchange', 1), (@q_id, 'b', 'Factor of production', 0), (@q_id, 'c', 'Method of taxation', 0), (@q_id, 'd', 'Source of government debt', 0);

-- Question 22
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The "Liquidity" of an asset refers to:', 'b', 'Liquidity is the ease and speed with which an asset can be converted into the economy’s medium of exchange (cash) without significant loss in value.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The interest rate earned', 0), (@q_id, 'b', 'Ease of conversion into cash', 1), (@q_id, 'c', 'The physical weight of the asset', 0), (@q_id, 'd', 'The risk of price fluctuations', 0);

-- Question 23
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'In a modern economy, "Commodity Money" differs from "Fiat Money" because commodity money:', 'c', 'Commodity money (like gold) has intrinsic value in other uses, whereas fiat money has value only because of government decree.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Is easier to carry', 0), (@q_id, 'b', 'Is issued by the government', 0), (@q_id, 'c', 'Has intrinsic value', 1), (@q_id, 'd', 'Cannot be used for trade', 0);

-- Question 24
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The central bank’s primary tool for controlling the money supply is:', 'd', 'Open Market Operations (buying and selling government bonds) is the most frequently used tool by central banks to influence the money supply.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Setting income tax rates', 0), (@q_id, 'b', 'Printing physical currency only', 0), (@q_id, 'c', 'Changing government spending', 0), (@q_id, 'd', 'Open market operations', 1);

-- Question 25
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'If the central bank wants to decrease the money supply, it should:', 'b', 'Selling government bonds removes liquidity from the banking system, thereby decreasing the money supply.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Buy government bonds', 0), (@q_id, 'b', 'Sell government bonds', 1), (@q_id, 'c', 'Lower the discount rate', 0), (@q_id, 'd', 'Lower the reserve requirement', 0);

-- Question 26
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The "Reserve Requirement" is the:', 'a', 'This is the minimum percentage of deposits that commercial banks are legally required to hold as reserves rather than lending out.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Minimum fraction of deposits banks must keep', 1), (@q_id, 'b', 'Total amount of gold held by the bank', 0), (@q_id, 'c', 'Interest rate paid on savings accounts', 0), (@q_id, 'd', 'Maximum amount a bank can lend to one person', 0);

-- Question 27
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The interest rate that the central bank charges commercial banks for short-term loans is the:', 'c', 'The discount rate is a key signaling tool; a higher rate discourages banks from borrowing and reduces the money supply.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Prime rate', 0), (@q_id, 'b', 'Federal funds rate', 0), (@q_id, 'c', 'Discount rate', 1), (@q_id, 'd', 'Mortgage rate', 0);

-- Question 28
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The "Money Multiplier" is calculated as:', 'b', 'The money multiplier (1/R) indicates the maximum amount of money the banking system generates with each dollar of excess reserves.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', '1 + Reserve Ratio', 0), (@q_id, 'b', '1 / Reserve Ratio', 1), (@q_id, 'c', 'Reserve Ratio / 100', 0), (@q_id, 'd', 'MPC / (1 - MPC)', 0);

-- Question 29
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'A "Bank Run" occurs when:', 'd', 'A bank run happens when a large number of customers withdraw their deposits simultaneously because they believe the bank might become insolvent.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The bank increases its interest rates', 0), (@q_id, 'b', 'The bank opens new branches', 0), (@q_id, 'c', 'The government takes over the bank', 0), (@q_id, 'd', 'Depositors rush to withdraw their money', 1);

-- Question 30
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The main goal of "Expansionary Monetary Policy" is to:', 'a', 'By increasing the money supply and lowering interest rates, expansionary policy aims to stimulate investment and reduce unemployment during a recession.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Increase aggregate demand', 1), (@q_id, 'b', 'Decrease the price level', 0), (@q_id, 'c', 'Increase the national debt', 0), (@q_id, 'd', 'Reduce the money supply', 0);

SET FOREIGN_KEY_CHECKS=1;
