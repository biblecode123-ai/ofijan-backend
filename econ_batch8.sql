-- Economics Exit Exam 2018 - Questions 81-90 (Batch 8)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Economics Exit Exam 2018' LIMIT 1);
SET @topic_id = (SELECT id FROM topics WHERE topic_name = 'Microeconomics' LIMIT 1);

-- Question 81
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'In a "Perfectly Competitive" market, a single firm is a:', 'b', 'Because there are many buyers and sellers of an identical product, no single firm can influence the market price.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Price maker', 0), (@q_id, 'b', 'Price taker', 1), (@q_id, 'c', 'Monopolist', 0), (@q_id, 'd', 'Market regulator', 0);

-- Question 82
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'For a perfectly competitive firm, Marginal Revenue (MR) is always equal to:', 'a', 'Since the firm can sell any quantity at the market price, every additional unit sold adds exactly the price to total revenue.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The market price', 1), (@q_id, 'b', 'Average total cost', 0), (@q_id, 'c', 'Total profit', 0), (@q_id, 'd', 'Zero', 0);

-- Question 83
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'To maximize profit, a firm should produce the quantity where:', 'c', 'The profit-maximization rule (MR = MC) applies to all firms regardless of market structure.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Total revenue is maximized', 0), (@q_id, 'b', 'Average cost is minimized', 0), (@q_id, 'c', 'Marginal Revenue = Marginal Cost', 1), (@q_id, 'd', 'Price = Fixed Cost', 0);

-- Question 84
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'A "Monopoly" is a market structure characterized by:', 'd', 'A monopoly exists when there is only one seller of a product for which there are no close substitutes.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Many sellers of identical products', 0), (@q_id, 'b', 'A few sellers of similar products', 0), (@q_id, 'c', 'Many sellers of differentiated products', 0), (@q_id, 'd', 'A single seller of a unique product', 1);

-- Question 85
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'Which of the following is a common "Barrier to Entry" in a monopoly?', 'b', 'Barriers like patents, government licenses, or exclusive ownership of resources prevent other firms from entering the market.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Low startup costs', 0), (@q_id, 'b', 'Patents and copyrights', 1), (@q_id, 'c', 'Perfect information', 0), (@q_id, 'd', 'Mobile factors of production', 0);

-- Question 86
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'Unlike a competitive firm, a monopolist faces a demand curve that is:', 'a', 'Because the monopolist is the entire market, it faces the downward-sloping market demand curve.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Downward-sloping', 1), (@q_id, 'b', 'Perfectly elastic', 0), (@q_id, 'c', 'Vertical', 0), (@q_id, 'd', 'Upward-sloping', 0);

-- Question 87
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'For a monopolist, Marginal Revenue (MR) is always:', 'c', 'To sell more units, a monopolist must lower the price on all units sold, making MR less than the price of the last unit.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Equal to the price', 0), (@q_id, 'b', 'Greater than the price', 0), (@q_id, 'c', 'Less than the price', 1), (@q_id, 'd', 'Constant at all levels of output', 0);

-- Question 88
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, '"Price Discrimination" occurs when a firm:', 'b', 'This practice involves charging different prices to different consumers for the same good based on their willingness to pay, not due to cost differences.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Charges the same price to everyone', 0), (@q_id, 'b', 'Charges different prices to different customers', 1), (@q_id, 'c', 'Lowers prices to drive out competitors', 0), (@q_id, 'd', 'Only sells to the government', 0);

-- Question 89
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'Compared to perfect competition, a monopoly usually results in:', 'd', 'Monopolies typically restrict output to raise prices, leading to lower quantity and higher prices for consumers.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Higher quantity and lower price', 0), (@q_id, 'b', 'Higher quantity and higher price', 0), (@q_id, 'c', 'Lower quantity and lower price', 0), (@q_id, 'd', 'Lower quantity and higher price', 1);

-- Question 90
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, @topic_id, 'A "Natural Monopoly" is most likely to occur in which industry?', 'a', 'Industries like water or electricity utilities have such high fixed costs that it is most efficient for one firm to serve the entire area.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Public utilities (Water/Electricity)', 1), (@q_id, 'b', 'Agriculture', 0), (@q_id, 'c', 'Retail clothing', 0), (@q_id, 'd', 'Fast food', 0);

SET FOREIGN_KEY_CHECKS=1;
