-- Economics Exit Exam 2018 - Questions 51-60 (Batch 5)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Economics Exit Exam 2018' LIMIT 1);

-- Ensure required topics exist
INSERT INTO topics (topic_name, created_at, updated_at) VALUES 
('Game Theory', NOW(), NOW())
ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);

-- Question 51
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'A "Market Failure" occurs when:', 'c', 'Market failure happens when the free market mechanism fails to allocate resources efficiently, leading to a loss of social welfare.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Prices are too high for consumers', 0), (@q_id, 'b', 'Firms make zero economic profit', 0), (@q_id, 'c', 'Resources are not allocated efficiently', 1), (@q_id, 'd', 'The government balances its budget', 0);

-- Question 52
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'Which of the following is an example of a "Negative Externality"?', 'b', 'Pollution is a classic negative externality where the production of a good imposes a cost on a third party who is not involved in the transaction.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A flu shot that protects others', 0), (@q_id, 'b', 'Air pollution from a factory', 1), (@q_id, 'c', 'A beautiful garden viewed by neighbors', 0), (@q_id, 'd', 'Education increasing workforce skills', 0);

-- Question 53
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'Public goods are characterized by being:', 'a', 'Public goods (like national defense) are non-excludable (you cannot stop someone from using it) and non-rivalrous (one person’s use does not reduce availability for others).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Non-excludable and non-rivalrous', 1), (@q_id, 'b', 'Excludable and rivalrous', 0), (@q_id, 'c', 'Excludable but non-rivalrous', 0), (@q_id, 'd', 'Produced only by private firms', 0);

-- Question 54
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'The "Free-Rider Problem" is most closely associated with:', 'd', 'Because public goods are non-excludable, individuals have an incentive to let others pay for the good while they consume it for free.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Private goods', 0), (@q_id, 'b', 'Common resources', 0), (@q_id, 'c', 'Monopoly pricing', 0), (@q_id, 'd', 'Public goods', 1);

-- Question 55
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'A "Natural Monopoly" occurs when:', 'b', 'A natural monopoly exists when a single firm can supply the entire market at a lower cost than two or more firms could, usually due to massive economies of scale.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Government grants an exclusive license', 0), (@q_id, 'b', 'Large economies of scale exist', 1), (@q_id, 'c', 'A firm owns all raw materials', 0), (@q_id, 'd', 'Demand is perfectly inelastic', 0);

-- Question 56
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Game Theory' LIMIT 1), 'In Game Theory, a "Nash Equilibrium" is a situation where:', 'c', 'A Nash Equilibrium occurs when each player chooses the best strategy possible, given the strategies chosen by the other players.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'One player wins and the other loses', 0), (@q_id, 'b', 'Both players collude to fix prices', 0), (@q_id, 'c', 'No player has an incentive to deviate', 1), (@q_id, 'd', 'Total utility is minimized', 0);

-- Question 57
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Game Theory' LIMIT 1), 'The "Prisoner’s Dilemma" demonstrates why:', 'a', 'It shows that two rational individuals might not cooperate, even if it appears that it is in their best interest to do so.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Cooperation is difficult to maintain', 1), (@q_id, 'b', 'Monopolies are always efficient', 0), (@q_id, 'c', 'Consumers always prefer lower prices', 0), (@q_id, 'd', 'Taxes reduce deadweight loss', 0);

-- Question 58
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'Asymmetric information occurs when:', 'b', 'This happens when one party in a transaction has more or better information than the other (e.g., a used car seller knowing more than the buyer).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Both parties have perfect information', 0), (@q_id, 'b', 'One party has more information than the other', 1), (@q_id, 'c', 'The government hides data from the public', 0), (@q_id, 'd', 'Prices change too rapidly to track', 0);

-- Question 59
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), 'Which of the following is a government intervention to correct a positive externality?', 'd', 'Subsidies (like for vaccinations or education) encourage increased consumption/production of goods that provide external benefits to society.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Imposing a corrective tax', 0), (@q_id, 'b', 'Setting a price ceiling', 0), (@q_id, 'c', 'Establishing a quota', 0), (@q_id, 'd', 'Providing a subsidy', 1);

-- Question 60
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microeconomics' LIMIT 1), '"Moral Hazard" refers to the tendency of:', 'a', 'Moral hazard occurs when a person takes more risks because someone else bears the cost of those risks (common in insurance markets).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Insured people to take less care', 1), (@q_id, 'b', 'Low-income people to save more', 0), (@q_id, 'c', 'Banks to stop lending', 0), (@q_id, 'd', 'Exporters to lower their prices', 0);

SET FOREIGN_KEY_CHECKS=1;
