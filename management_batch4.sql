-- Management Exit Exam 2018 - Questions 31-40 (Batch 4)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Management Exit Exam 2018' LIMIT 1);

-- Question 31
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Decision Making' LIMIT 1), 'The physical arrangement of resources (including people) in the production process is called:', 'b', 'Facility layout refers to the configuration of departments, work centers, and equipment to ensure a smooth flow of work.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Product design', 0), (@q_id, 'b', 'Facility layout', 1), (@q_id, 'c', 'Process planning', 0), (@q_id, 'd', 'Capacity planning', 0);

-- Question 32
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Financial Management' LIMIT 1), 'Which financial ratio measures a company’s ability to meet its short-term obligations using its most liquid assets?', 'c', 'The Quick Ratio (or Acid-Test Ratio) excludes inventory from current assets to provide a stricter measure of immediate liquidity.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Debt-to-equity ratio', 0), (@q_id, 'b', 'Return on investment', 0), (@q_id, 'c', 'Quick ratio', 1), (@q_id, 'd', 'Inventory turnover', 0);

-- Question 33
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'An organizational design that groups together similar or related occupational specialties is a:', 'a', 'Functional structure organizes the company by specialty (e.g., Marketing, Finance, HR), allowing for deep expertise in each area.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Functional structure', 1), (@q_id, 'b', 'Divisional structure', 0), (@q_id, 'c', 'Matrix structure', 0), (@q_id, 'd', 'Network structure', 0);

-- Question 34
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'In Porter’s Five Forces model, the threat of new entrants is high when:', 'd', 'Low barriers to entry (such as low startup costs or lack of specialized knowledge) make it easier for new competitors to enter the market.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Switching costs are high', 0), (@q_id, 'b', 'Brand loyalty is strong', 0), (@q_id, 'c', 'Capital requirements are huge', 0), (@q_id, 'd', 'Barriers to entry are low', 1);

-- Question 35
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Decision Making' LIMIT 1), 'A production system in which inventory is received and used only as it is needed is called:', 'b', 'Just-In-Time (JIT) manufacturing reduces waste and inventory costs by coordinating supplies to arrive exactly when production begins.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Mass production', 0), (@q_id, 'b', 'Just-in-time (JIT)', 1), (@q_id, 'c', 'Batch processing', 0), (@q_id, 'd', 'Lean manufacturing', 0);

-- Question 36
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The obligation or expectation to perform any assigned duties is known as:', 'a', 'Responsibility is the duty to carry out the tasks that have been assigned through the delegation of authority.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Responsibility', 1), (@q_id, 'b', 'Authority', 0), (@q_id, 'c', 'Accountability', 0), (@q_id, 'd', 'Delegation', 0);

-- Question 37
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Marketing Management' LIMIT 1), 'A strategy of setting a high price for a new product to "skim" maximum revenues layer by layer from the segments willing to pay the high price is:', 'c', 'Market-skimming pricing is often used for innovative tech products before lowering prices to reach more price-sensitive customers.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Penetration pricing', 0), (@q_id, 'b', 'Psychological pricing', 0), (@q_id, 'c', 'Market-skimming pricing', 1), (@q_id, 'd', 'Cost-plus pricing', 0);

-- Question 38
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Human Resource Management' LIMIT 1), 'Which of the following is a non-monetary reward used to motivate employees?', 'd', 'Job enrichment involves adding more meaningful tasks and responsibilities to a job to make it more challenging and rewarding.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Stock options', 0), (@q_id, 'b', 'Performance bonus', 0), (@q_id, 'c', 'Commission', 0), (@q_id, 'd', 'Job enrichment', 1);

-- Question 39
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'A temporary endeavor undertaken to create a unique product, service, or result is a:', 'b', 'This is the standard definition of a Project, distinguishing it from ongoing, repetitive business operations.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Program', 0), (@q_id, 'b', 'Project', 1), (@q_id, 'c', 'Operation', 0), (@q_id, 'd', 'Process', 0);

-- Question 40
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The process of managing the entire sequence of activities and information flows along the entire value chain is:', 'a', 'Value chain management focuses on optimizing every step from raw material procurement to the final delivery to the customer.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Value chain management', 1), (@q_id, 'b', 'Supply chain management', 0), (@q_id, 'c', 'Total quality management', 0), (@q_id, 'd', 'Business process reengineering', 0);

SET FOREIGN_KEY_CHECKS=1;
