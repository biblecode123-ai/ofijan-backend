-- Adjusted Seeder for Biology Exit Exam 2018
-- This script uses correct IDs based on the current database state:
-- Biology Department: ID 20
-- Exit Exam Category: ID 5

SET FOREIGN_KEY_CHECKS=0;

-- 1. Clean up existing data for this exam title to prevent duplicates
DELETE FROM questions WHERE exam_id IN (SELECT id FROM exams WHERE exam_title = 'Biology Exit Exam 2018');
DELETE FROM exams WHERE exam_title = 'Biology Exit Exam 2018';

-- 2. Create the Exam record
-- Category 5 is 'Exit Exam', Department 20 is 'Biology'
INSERT INTO exams (exam_title, category_id, department_id, is_active, created_by, created_at, updated_at) 
VALUES ('Biology Exit Exam 2018', 5, 20, 1, 1, NOW(), NOW());

SET @exam_id = LAST_INSERT_ID();

-- 3. Insert/Update Topics
INSERT INTO topics (topic_name, created_at, updated_at) VALUES 
('Parasitology', NOW(), NOW()),
('Ecology', NOW(), NOW()),
('Genetics', NOW(), NOW()),
('Molecular Biology', NOW(), NOW()),
('Microbiology', NOW(), NOW()),
('Research Methods', NOW(), NOW())
ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);

-- 4. Insert Questions & Options
-- Note: We use subqueries to get the correct topic_id dynamically

-- Question 1
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at) 
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Parasitology' LIMIT 1), 'Suppose you are in parasitology lab to examine and identify parasitic infections in the given fecal specimen by your instructor. You made direct saline test using laboratory manual protocols and observed a rapid unidirectional motile trophozoit. Then you might suggest that this parasite is a trophozoite of', 'd', NULL, 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Entamoeba coli', 0), (@q_id, 'b', 'Entamoeba dispar', 0), (@q_id, 'c', 'Enteamoeba gingivalis', 0), (@q_id, 'd', 'Entamoeba histolytica', 1);

-- Question 2
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at) 
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'An association in which both of the partners are benefitted', 'c', NULL, 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Parasitism', 0), (@q_id, 'b', 'Commensalism', 0), (@q_id, 'c', 'Mutualism', 1), (@q_id, 'd', 'Phoresis', 0);

-- Question 3
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at) 
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'Which one of the following genetic defects arises from monosomy?', 'c', NULL, 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Down syndrome', 0), (@q_id, 'b', 'Klinefter syndrome', 0), (@q_id, 'c', 'Turner syndrome', 1), (@q_id, 'd', 'Edward syndrome', 0);

-- Question 4
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at) 
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Among the following, choose the wrong statement about the formation of the replication fork.', 'b', NULL, 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'It results in a structure having two branching “pongs”.', 0), (@q_id, 'b', 'It is created by ligases', 1), (@q_id, 'c', 'It is a structure that forms within the nucleus during DNA replication', 0), (@q_id, 'd', 'It contains Okazaki fragments', 0);

-- Question 5
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at) 
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'The presence of cilia and flagella in some eukaryotes illustrates:', 'a', NULL, 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'ability to move from place to place', 1), (@q_id, 'b', 'lack of true nucleus', 0), (@q_id, 'c', 'absence of membrane bounded organelles', 0), (@q_id, 'd', 'ability to cause diseases', 0);

-- Question 6
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at) 
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'In which one of the following ecological natality is correctly described?', 'c', NULL, 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'It is a constant natality for a population', 0), (@q_id, 'b', 'It occurs when there are no ecological limiting factors', 0), (@q_id, 'c', 'It refers to population increase under actual environmental conditions', 1), (@q_id, 'd', 'It involves maximum production of new individuals under ideal conditions', 0);

-- Question 7
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at) 
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Research Methods' LIMIT 1), 'Which one of the following does not indicate research misconduct?', 'a', NULL, 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Paraphrasing', 1), (@q_id, 'b', 'Plagiarizing', 0), (@q_id, 'c', 'Fabricating', 0), (@q_id, 'd', 'Falsifying', 0);

-- Question 8
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at) 
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Suppose you want to sterilize microbial tools using heat. Which one of the following is correct with regard to your sterilization?', 'c', NULL, 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Saturated steam is less effective to destroy vegetative cells.', 0), (@q_id, 'b', 'Steam sterilization is done using autoclave at 1210c temperature and 15 lbs of pressure.', 0), (@q_id, 'c', 'Dry heating is less effective than moist heat sterilization.', 1), (@q_id, 'd', 'Dry heating requires less time than moist heating during sterilization process.', 0);

-- Question 9
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at) 
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'Which one of the following population distribution is very common in nature?', 'c', NULL, 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Uniform distribution', 0), (@q_id, 'b', 'Random distribution', 0), (@q_id, 'c', 'Clumped distribution', 1), (@q_id, 'd', 'Even distribution', 0);

-- Question 10
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at) 
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'After performing purification of DNA extract, the biologist wants to quantify it in the laboratory. How can he/she proceed with the quantifications?', 'a', NULL, 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'By measuring absorbance', 1), (@q_id, 'b', 'By measuring pressure', 0), (@q_id, 'c', 'By measuring reflectance', 0), (@q_id, 'd', 'By measuring temperature', 0);

-- Question 11
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'In humans, the male has X and Y sex chromosomes. The presence of the Y chromosome in the male is responsible for:', 'a', 'The Y chromosome contains the SRY gene, which triggers the development of testes and the male phenotype.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Determination of maleness', 1), (@q_id, 'b', 'Determination of femaleness', 0), (@q_id, 'c', 'Production of estrogen', 0), (@q_id, 'd', 'Survival of the embryo', 0);

-- Question 12
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which of the following is NOT a characteristic of DNA replication?', 'd', 'DNA replication is semi-conservative, occurs in the 5'' to 3'' direction, and is bidirectional; however, it requires RNA primers to initiate synthesis, so it is not independent of RNA.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Semi-conservative', 0), (@q_id, 'b', 'Occurs in 5'' to 3'' direction', 0), (@q_id, 'c', 'Bidirectional', 0), (@q_id, 'd', 'Independent of RNA primers', 1);

-- Question 13
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which one of the following is a Gram-positive bacterium?', 'c', 'Staphylococcus aureus is a classic Gram-positive coccus, while the others listed are Gram-negative.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Escherichia coli', 0), (@q_id, 'b', 'Salmonella typhi', 0), (@q_id, 'c', 'Staphylococcus aureus', 1), (@q_id, 'd', 'Vibrio cholerae', 0);

-- Question 14
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'The primary producers in a hydrothermal vent ecosystem are:', 'b', 'In the absence of sunlight, chemosynthetic bacteria use chemical energy (like hydrogen sulfide) to produce organic matter.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Phytoplankton', 0), (@q_id, 'b', 'Chemosynthetic bacteria', 1), (@q_id, 'c', 'Algae', 0), (@q_id, 'd', 'Zooplankton', 0);

-- Question 15
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Parasitology' LIMIT 1), 'Which of the following parasites is transmitted by the bite of an infected tsetse fly?', 'd', 'Trypanosoma brucei, which causes African Sleeping Sickness, is transmitted by the tsetse fly.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Plasmodium falciparum', 0), (@q_id, 'b', 'Leishmania donovani', 0), (@q_id, 'c', 'Wuchereria bancrofti', 0), (@q_id, 'd', 'Trypanosoma brucei', 1);

-- Question 16
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'A person with Blood Group O has:', 'c', 'Group O individuals lack both A and B antigens on their red cells but have both anti-A and anti-B antibodies in their plasma.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A and B antigens', 0), (@q_id, 'b', 'No antibodies in plasma', 0), (@q_id, 'c', 'Anti-A and Anti-B antibodies', 1), (@q_id, 'd', 'Only Anti-A antibodies', 0);

-- Question 17
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'The process by which mRNA is synthesized from a DNA template is called:', 'a', 'Transcription is the specific biological process of copying a gene''s DNA sequence into an RNA messenger.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Transcription', 1), (@q_id, 'b', 'Translation', 0), (@q_id, 'c', 'Transformation', 0), (@q_id, 'd', 'Translocation', 0);

-- Question 18
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'Which of the following is a density-independent factor that limits population growth?', 'd', 'Natural disasters like floods affect populations regardless of their density, unlike competition or disease.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Predation', 0), (@q_id, 'b', 'Competition', 0), (@q_id, 'c', 'Disease', 0), (@q_id, 'd', 'Flood', 1);

-- Question 19
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which part of the microscope is used to adjust the amount of light reaching the specimen?', 'b', 'The iris diaphragm (or condenser) controls the diameter of the light beam that enters the lens system.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Eyepiece', 0), (@q_id, 'b', 'Diaphragm', 1), (@q_id, 'c', 'Objective lens', 0), (@q_id, 'd', 'Stage clips', 0);

-- Question 20
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Research Methods' LIMIT 1), 'A hypothesis is best defined as:', 'a', 'In the scientific method, a hypothesis is a tentative, testable explanation for an observation.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A testable explanation', 1), (@q_id, 'b', 'A proven fact', 0), (@q_id, 'c', 'An observation', 0), (@q_id, 'd', 'A conclusion', 0);

SET FOREIGN_KEY_CHECKS=1;
