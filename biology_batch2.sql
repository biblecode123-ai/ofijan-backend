-- Biology Exit Exam 2018 - Questions 21-40 (Batch 2)
-- Appends to existing exam without re-creating it

SET FOREIGN_KEY_CHECKS=0;

-- Get the existing exam_id
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Biology Exit Exam 2018' LIMIT 1);

-- =============================================
-- Questions 21-30
-- =============================================

-- Question 21
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which molecule carries the genetic information from the DNA in the nucleus to the ribosome in the cytoplasm?', 'b', 'Messenger RNA (mRNA) acts as the bridge that carries the genetic code from DNA to the site of protein synthesis.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'tRNA', 0), (@q_id, 'b', 'mRNA', 1), (@q_id, 'c', 'rRNA', 0), (@q_id, 'd', 'snRNA', 0);

-- Question 22
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'In a Mendelian monohybrid cross, what is the expected phenotypic ratio of the F2 generation?', 'c', 'According to Mendel''s laws, crossing two heterozygotes results in a 3:1 ratio of dominant to recessive phenotypes.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', '1:2:1', 0), (@q_id, 'b', '9:3:3:1', 0), (@q_id, 'c', '3:1', 1), (@q_id, 'd', '1:1', 0);

-- Question 23
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'The primary function of the bacterial cell wall is to:', 'a', 'The cell wall provides structural integrity and prevents the cell from bursting due to osmotic pressure.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Provide protection against osmotic lysis', 1), (@q_id, 'b', 'Store genetic information', 0), (@q_id, 'c', 'Regulate nutrient transport', 0), (@q_id, 'd', 'Facilitate cell movement', 0);

-- Question 24
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'Which of the following describes a population that has reached its carrying capacity?', 'd', 'Carrying capacity is the maximum population size an environment can sustain; at this point, the growth rate becomes zero.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Growth is exponential', 0), (@q_id, 'b', 'Birth rate exceeds death rate', 0), (@q_id, 'c', 'Resources are unlimited', 0), (@q_id, 'd', 'The growth rate is zero', 1);

-- Question 25
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Parasitology' LIMIT 1), 'The infective stage of Plasmodium falciparum to humans is the:', 'a', 'Sporozoites are the form of the malaria parasite injected into the human host by an infected female Anopheles mosquito.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Sporozoite', 1), (@q_id, 'b', 'Merozoite', 0), (@q_id, 'c', 'Trophozoite', 0), (@q_id, 'd', 'Gametocyte', 0);

-- Question 26
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which enzyme is responsible for unwinding the DNA double helix during replication?', 'b', 'Helicase breaks the hydrogen bonds between the bases to "unzip" the DNA strands for replication.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Ligase', 0), (@q_id, 'b', 'Helicase', 1), (@q_id, 'c', 'DNA Polymerase', 0), (@q_id, 'd', 'Primase', 0);

-- Question 27
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'Which of the following is an example of an autosomal recessive disorder?', 'd', 'Cystic fibrosis is inherited in an autosomal recessive pattern, meaning an individual must inherit two mutated alleles.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Huntington disease', 0), (@q_id, 'b', 'Hemophilia', 0), (@q_id, 'c', 'Down syndrome', 0), (@q_id, 'd', 'Cystic fibrosis', 1);

-- Question 28
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'The relationship between a lion and a zebra is an example of:', 'c', 'Predation is an interaction where one organism (predator) kills and eats another (prey).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Mutualism', 0), (@q_id, 'b', 'Commensalism', 0), (@q_id, 'c', 'Predation', 1), (@q_id, 'd', 'Parasitism', 0);

-- Question 29
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which of the following is used as a counterstain in the Gram staining procedure?', 'b', 'Safranin is the red/pink counterstain used to color Gram-negative bacteria after they have been decolorized.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Crystal violet', 0), (@q_id, 'b', 'Safranin', 1), (@q_id, 'c', 'Iodine', 0), (@q_id, 'd', 'Alcohol', 0);

-- Question 30
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Research Methods' LIMIT 1), 'In an experiment, the variable that is deliberately changed by the researcher is the:', 'a', 'The independent variable is the factor being manipulated to observe its effect on the dependent variable.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Independent variable', 1), (@q_id, 'b', 'Dependent variable', 0), (@q_id, 'c', 'Control variable', 0), (@q_id, 'd', 'Constant variable', 0);

-- =============================================
-- Questions 31-40
-- =============================================

-- Question 31
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which of the following is the final electron acceptor in aerobic respiration?', 'a', 'In aerobic respiration, oxygen (O2) acts as the final electron acceptor at the end of the electron transport chain, forming water.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Oxygen', 1), (@q_id, 'b', 'Carbon dioxide', 0), (@q_id, 'c', 'Water', 0), (@q_id, 'd', 'Glucose', 0);

-- Question 32
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'A chromosome with the centromere located very close to one end is described as:', 'c', 'Acrocentric chromosomes have the centromere placed such that one arm is substantially shorter than the other.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Metacentric', 0), (@q_id, 'b', 'Submetacentric', 0), (@q_id, 'c', 'Acrocentric', 1), (@q_id, 'd', 'Telocentric', 0);

-- Question 33
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'The thermal death time (TDT) is defined as:', 'b', 'TDT is the shortest length of time required to kill all test microbes at a specified temperature.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The temperature required to kill all microbes in 10 minutes', 0), (@q_id, 'b', 'The shortest time required to kill all microbes at a specific temperature', 1), (@q_id, 'c', 'The time required to kill 90% of a population', 0), (@q_id, 'd', 'The maximum temperature a microbe can survive', 0);

-- Question 34
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'Which of the following describes the role of a keystone species in an ecosystem?', 'd', 'A keystone species has a disproportionately large effect on its natural environment relative to its abundance, maintaining ecosystem structure.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The most abundant species in a community', 0), (@q_id, 'b', 'A species that migrates seasonally', 0), (@q_id, 'c', 'The first species to colonize a new area', 0), (@q_id, 'd', 'A species that exerts strong control on community structure', 1);

-- Question 35
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Parasitology' LIMIT 1), 'Which of the following is the vector for Leishmania parasites?', 'b', 'Leishmaniasis is transmitted to humans through the bite of infected female phlebotomine sandflies.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Anopheles mosquito', 0), (@q_id, 'b', 'Sandfly', 1), (@q_id, 'c', 'Tsetse fly', 0), (@q_id, 'd', 'Housefly', 0);

-- Question 36
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'In DNA, the nitrogenous bases are held together by:', 'c', 'Hydrogen bonds between complementary base pairs (A-T and G-C) provide the stability to the DNA double helix.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Ionic bonds', 0), (@q_id, 'b', 'Covalent bonds', 0), (@q_id, 'c', 'Hydrogen bonds', 1), (@q_id, 'd', 'Peptide bonds', 0);

-- Question 37
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'Down syndrome is typically caused by:', 'a', 'Down syndrome (Trisomy 21) is usually the result of non-disjunction during meiosis, leading to an extra copy of chromosome 21.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Trisomy 21', 1), (@q_id, 'b', 'Monosomy X', 0), (@q_id, 'c', 'Deletion of chromosome 5', 0), (@q_id, 'd', 'Inversion of chromosome 9', 0);

-- Question 38
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'In which type of interaction does one species benefit while the other is neither helped nor harmed?', 'b', 'Commensalism is a long-term biological interaction in which members of one species gain benefits while those of the other species derive neither benefit nor harm.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Mutualism', 0), (@q_id, 'b', 'Commensalism', 1), (@q_id, 'c', 'Parasitism', 0), (@q_id, 'd', 'Competition', 0);

-- Question 39
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which type of ELISA is used to detect the presence of specific antibodies in a patient sample?', 'b', 'Indirect ELISA is commonly used to detect antibodies (like HIV antibodies) by using a known antigen to capture them.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Direct ELISA', 0), (@q_id, 'b', 'Indirect ELISA', 1), (@q_id, 'c', 'Sandwich ELISA', 0), (@q_id, 'd', 'Competitive ELISA', 0);

-- Question 40
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Research Methods' LIMIT 1), 'A peer-reviewed journal is one that:', 'd', 'Peer review involves experts in the field evaluating a manuscript for quality and accuracy before it is accepted for publication.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Is published daily', 0), (@q_id, 'b', 'Is written by students', 0), (@q_id, 'c', 'Is not available online', 0), (@q_id, 'd', 'Uses experts to evaluate manuscripts before publication', 1);

SET FOREIGN_KEY_CHECKS=1;
