-- Economics Exit Exam 2018 - Questions 61-70 (Batch 6)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Economics Exit Exam 2018' LIMIT 1);
SET @topic_id = (SELECT id FROM topics WHERE topic_name = 'Microeconomics' LIMIT 1);

-- Question 61
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'In an "Oligopoly" market structure, the most distinguishing feature is:', 'b', 'Oligopolies consist of a few large firms whose decisions regarding price and output are interdependent.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A single seller', 0), (@q_id, 'b', 'Mutual interdependence', 1), (@q_id, 'c', 'Large number of small firms', 0), (@q_id, 'd', 'Perfectly elastic demand', 0);

-- Question 62
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'A "Cartel" is a group of firms that formally agree to:', 'a', 'Cartels act like a monopoly by coordinating prices and limiting output to maximize joint profits.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Restrict output and raise prices', 1), (@q_id, 'b', 'Increase competition', 0), (@q_id, 'c', 'Lower barriers to entry', 0), (@q_id, 'd', 'Maximize consumer surplus', 0);

-- Question 63
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'Monopolistic competition is characterized by:', 'c', 'This market features many firms selling differentiated products, giving them some control over price.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Identical products', 0), (@q_id, 'b', 'No barriers to exit', 0), (@q_id, 'c', 'Product differentiation', 1), (@q_id, 'd', 'Total price-taking behavior', 0);

-- Question 64
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The "Marginal Product of Labor" (MPL) is defined as:', 'b', 'MPL is the additional output produced by hiring one more unit of labor while keeping other inputs constant.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Total output / Total labor', 0), (@q_id, 'b', 'Change in output / Change in labor', 1), (@q_id, 'c', 'Price of the product x Quantity', 0), (@q_id, 'd', 'Total cost / Total labor', 0);

-- Question 65
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The "Law of Diminishing Marginal Returns" states that as more of a variable input is added to a fixed input:', 'd', 'Eventually, the marginal product of the variable input will decline as the fixed factor becomes overcrowded.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Total output begins to fall', 0), (@q_id, 'b', 'Average product is maximized', 0), (@q_id, 'c', 'Variable costs become zero', 0), (@q_id, 'd', 'Marginal product eventually decreases', 1);

-- Question 66
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'Average Total Cost (ATC) is calculated as:', 'a', 'ATC is the sum of all costs (fixed and variable) divided by the total number of units produced.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Total Cost / Quantity', 1), (@q_id, 'b', 'Variable Cost / Quantity', 0), (@q_id, 'c', 'Change in Total Cost / Change in Q', 0), (@q_id, 'd', 'Price x Quantity', 0);

-- Question 67
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'When Marginal Cost (MC) is less than Average Total Cost (ATC):', 'c', 'If the cost of the next unit is lower than the average, it pulls the average down.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'ATC must be rising', 0), (@q_id, 'b', 'ATC is at its maximum', 0), (@q_id, 'c', 'ATC must be falling', 1), (@q_id, 'd', 'MC must be zero', 0);

-- Question 68
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'In the long run, all production inputs are:', 'b', 'In the long run, there are no fixed costs; firms can change the scale of their production facilities and all other inputs.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Fixed', 0), (@q_id, 'b', 'Variable', 1), (@q_id, 'c', 'Sunk', 0), (@q_id, 'd', 'Constant', 0);

-- Question 69
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, '"Economies of Scale" occur when:', 'a', 'This happens when the long-run average total cost declines as the quantity of output increases.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Long-run ATC falls as Q increases', 1), (@q_id, 'b', 'Long-run ATC rises as Q increases', 0), (@q_id, 'c', 'Total cost remains constant', 0), (@q_id, 'd', 'Short-run MC equals Price', 0);

-- Question 70
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'The "Shutdown Point" for a firm in the short run occurs when price falls below:', 'd', 'If price cannot even cover Average Variable Cost, the firm minimizes losses by stopping production immediately.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Average Total Cost (ATC)', 0), (@q_id, 'b', 'Marginal Cost (MC)', 0), (@q_id, 'c', 'Average Fixed Cost (AFC)', 0), (@q_id, 'd', 'Average Variable Cost (AVC)', 1);

SET FOREIGN_KEY_CHECKS=1;
