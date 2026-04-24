-- Management Exit Exam 2018 - Questions 11-20 (Batch 2)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Management Exit Exam 2018' LIMIT 1);

-- Question 11
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which theory of motivation suggests that behavior is a function of its consequences?', 'b', 'Reinforcement theory focuses on the idea that rewarded behavior is likely to be repeated, while punished behavior is less likely to recur.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Equity theory', 0), (@q_id, 'b', 'Reinforcement theory', 1), (@q_id, 'c', 'Expectancy theory', 0), (@q_id, 'd', 'Goal-setting theory', 0);

-- Question 12
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'In Maslow’s Hierarchy of Needs, the need for air, food, drink, and shelter are classified as:', 'a', 'Physiological needs are the most basic biological requirements for human survival and form the base of Maslow’s pyramid.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Physiological needs', 1), (@q_id, 'b', 'Safety needs', 0), (@q_id, 'c', 'Social needs', 0), (@q_id, 'd', 'Esteem needs', 0);

-- Question 13
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which leadership style is characterized by a leader who centralizes authority and dictates work methods?', 'c', 'Autocratic (or Dictatorial) leadership involves total control by the leader with little to no input from subordinates.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Democratic', 0), (@q_id, 'b', 'Laissez-faire', 0), (@q_id, 'c', 'Autocratic', 1), (@q_id, 'd', 'Transformational', 0);

-- Question 14
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Herzberg’s Two-Factor Theory identifies "Hygiene Factors" as those that:', 'd', 'According to Herzberg, hygiene factors (like salary and working conditions) do not motivate if present, but cause dissatisfaction if absent.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Directly motivate employees', 0), (@q_id, 'b', 'Lead to long-term satisfaction', 0), (@q_id, 'c', 'Are related to the content of the work', 0), (@q_id, 'd', 'Prevent job dissatisfaction', 1);

-- Question 15
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The leadership grid (Managerial Grid) evaluates leaders based on which two dimensions?', 'b', 'Developed by Blake and Mouton, the grid measures "Concern for People" and "Concern for Production."', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Task and Relationship', 0), (@q_id, 'b', 'Concern for People and Production', 1), (@q_id, 'c', 'Internal and External focus', 0), (@q_id, 'd', 'Efficiency and Effectiveness', 0);

-- Question 16
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Strategic Management' LIMIT 1), 'The process of monitoring activities to ensure they are being accomplished as planned is:', 'a', 'Controlling is the management function that compares actual performance against standards and takes corrective action.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Controlling', 1), (@q_id, 'b', 'Organizing', 0), (@q_id, 'c', 'Planning', 0), (@q_id, 'd', 'Leading', 0);

-- Question 17
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'Which of the following is an example of an "Intrinsic" motivator?', 'c', 'Intrinsic motivation comes from internal rewards, such as a sense of personal achievement or enjoying the task itself.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A salary increase', 0), (@q_id, 'b', 'A job promotion', 0), (@q_id, 'c', 'Sense of accomplishment', 1), (@q_id, 'd', 'A public award', 0);

-- Question 18
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Human Resource Management' LIMIT 1), 'A performance appraisal method that evaluates an employee based on feedback from supervisors, peers, and subordinates is:', 'd', 'The 360-degree appraisal provides a comprehensive view of performance by gathering data from all stakeholders surrounding the employee.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Graphic rating scale', 0), (@q_id, 'b', 'Critical incident method', 0), (@q_id, 'c', 'Management by Objectives', 0), (@q_id, 'd', '360-degree feedback', 1);

-- Question 19
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'According to the Path-Goal Theory, a leader who lets subordinates know what is expected of them is using:', 'a', 'Directive leadership involves providing specific guidance and clarifying expectations to help employees reach their goals.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Directive leadership', 1), (@q_id, 'b', 'Supportive leadership', 0), (@q_id, 'c', 'Participative leadership', 0), (@q_id, 'd', 'Achievement-oriented leadership', 0);

-- Question 20
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Principles of Management' LIMIT 1), 'The stage of group development characterized by conflict and competition as members settle on roles is:', 'b', 'In Tuckman’s Model, the "Storming" stage is where members push boundaries and conflict arises before the group reaches cohesion.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Forming', 0), (@q_id, 'b', 'Storming', 1), (@q_id, 'c', 'Norming', 0), (@q_id, 'd', 'Performing', 0);

SET FOREIGN_KEY_CHECKS=1;
