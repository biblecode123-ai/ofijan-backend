-- Economics Exit Exam 2018 - Questions 71-80 (Batch 7)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Economics Exit Exam 2018' LIMIT 1);
SET @topic_id = (SELECT id FROM topics WHERE topic_name = 'Microeconomics' LIMIT 1);

-- Question 71
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The satisfaction or pleasure received from consuming a good or service is called:', 'b', 'In economics, utility is the measure of "usefulness" or satisfaction a consumer derives from a product.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Profit', 0), (@q_id, 'b', 'Utility', 1), (@q_id, 'c', 'Revenue', 0), (@q_id, 'd', 'Equilibrium', 0);

-- Question 72
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The "Law of Diminishing Marginal Utility" states that as a person consumes more of a good:', 'a', 'While total utility may increase, the extra satisfaction gained from each additional unit consumed eventually decreases.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Additional satisfaction declines', 1), (@q_id, 'b', 'Total satisfaction declines', 0), (@q_id, 'c', 'The price of the good falls', 0), (@q_id, 'd', 'Demand becomes perfectly elastic', 0);

-- Question 73
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'A consumer is in equilibrium when they allocate their income such that:', 'c', 'Equilibrium is reached when the marginal utility per dollar spent is equal across all goods purchased (MUx/Px = MUy/Py).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Total utility is zero', 0), (@q_id, 'b', 'Marginal utility is maximized', 0), (@q_id, 'c', 'Marginal utility per dollar is equal for all goods', 1), (@q_id, 'd', 'They spend half their income on food', 0);

-- Question 74
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'An "Indifference Curve" shows combinations of two goods that yield:', 'd', 'By definition, every point on an indifference curve provides the consumer with the exact same level of total utility.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Different levels of utility', 0), (@q_id, 'b', 'Zero utility', 0), (@q_id, 'c', 'Maximally increasing utility', 0), (@q_id, 'd', 'The same level of utility', 1);

-- Question 75
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The slope of an indifference curve is known as the:', 'b', 'The Marginal Rate of Substitution (MRS) represents the rate at which a consumer is willing to trade one good for another while staying equally satisfied.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Marginal Cost', 0), (@q_id, 'b', 'Marginal Rate of Substitution', 1), (@q_id, 'c', 'Opportunity Cost', 0), (@q_id, 'd', 'Budget constraint', 0);

-- Question 76
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, '"Consumer Surplus" is the difference between:', 'a', 'It is the gain obtained by consumers because they are able to purchase a product for a price that is less than the highest price they were willing to pay.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Willingness to pay and the actual price', 1), (@q_id, 'b', 'Price and cost of production', 0), (@q_id, 'c', 'Total revenue and total cost', 0), (@q_id, 'd', 'Imports and exports', 0);

-- Question 77
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'A "Price Ceiling" set below the equilibrium price typically results in:', 'c', 'Because the price is artificially low, quantity demanded exceeds quantity supplied, creating a persistent shortage.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A surplus', 0), (@q_id, 'b', 'Market clearing', 0), (@q_id, 'c', 'A shortage', 1), (@q_id, 'd', 'Lower production costs', 0);

-- Question 78
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The loss in total surplus that occurs when a market is not in equilibrium (e.g., due to a tax) is:', 'd', 'Deadweight loss represents the cost to society created by market inefficiency, where the loss to buyers and sellers exceeds the revenue raised by the government.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Producer surplus', 0), (@q_id, 'b', 'Consumer gain', 0), (@q_id, 'c', 'External benefit', 0), (@q_id, 'd', 'Deadweight loss', 1);

-- Question 79
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'A "Price Floor" like the minimum wage is designed to help:', 'b', 'Price floors are typically set above equilibrium to guarantee a minimum income for sellers (or workers in the labor market).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Consumers', 0), (@q_id, 'b', 'Sellers/Suppliers', 1), (@q_id, 'c', 'Foreign importers', 0), (@q_id, 'd', 'Tax collectors', 0);

-- Question 80
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'If the price elasticity of demand is 0.5, the demand is considered:', 'a', 'Demand is inelastic when the absolute value of the elasticity is less than 1, meaning consumers are relatively unresponsive to price changes.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Inelastic', 1), (@q_id, 'b', 'Elastic', 0), (@q_id, 'c', 'Unit elastic', 0), (@q_id, 'd', 'Perfectly elastic', 0);

SET FOREIGN_KEY_CHECKS=1;
