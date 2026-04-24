-- Biology Exit Exam 2018 - Questions 81-100 (Final Batch)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Biology Exit Exam 2018' LIMIT 1);

-- Question 81
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which type of immunity is acquired by a child through the placenta or breast milk?', 'b', 'Passive natural immunity involves the transfer of pre-formed antibodies (IgG via placenta or IgA via milk) from mother to child.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Active natural immunity', 0), (@q_id, 'b', 'Passive natural immunity', 1), (@q_id, 'c', 'Active artificial immunity', 0), (@q_id, 'd', 'Passive artificial immunity', 0);

-- Question 82
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'In photosynthesis, the light-independent reactions (Calvin Cycle) take place in the:', 'c', 'While the light reactions occur in the thylakoids, the Calvin Cycle uses ATP and NADPH to fix carbon in the chloroplast stroma.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Thylakoid membrane', 0), (@q_id, 'b', 'Lumen', 0), (@q_id, 'c', 'Stroma', 1), (@q_id, 'd', 'Outer membrane', 0);

-- Question 83
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'Which of the following is used as a vector for gene cloning in plants?', 'a', 'The Ti (tumor-inducing) plasmid from Agrobacterium tumefaciens is the most widely used vector for plant genetic engineering.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Ti plasmid', 1), (@q_id, 'b', 'pBR322', 0), (@q_id, 'c', 'Lambda phage', 0), (@q_id, 'd', 'BAC', 0);

-- Question 84
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'Which of the following is an example of an ecosystem service provided by wetlands?', 'd', 'Wetlands act as natural filters that purify water, control floods, and provide critical habitats for biodiversity.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Soil erosion', 0), (@q_id, 'b', 'Desertification', 0), (@q_id, 'c', 'Deforestation', 0), (@q_id, 'd', 'Water purification', 1);

-- Question 85
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Parasitology' LIMIT 1), 'The method of diagnosing Enterobius vermicularis (pinworm) is usually:', 'b', 'The "Scotch Tape" or cellulose tape test is used to collect eggs from the perianal skin, where the female worm deposits them at night.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Stool concentration', 0), (@q_id, 'b', 'Cellulose tape test', 1), (@q_id, 'c', 'Blood film', 0), (@q_id, 'd', 'Urine analysis', 0);

-- Question 86
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which of the following hormones is responsible for the "fight or flight" response?', 'a', 'Epinephrine (adrenaline) is released by the adrenal medulla to rapidly prepare the body for action during stress.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Epinephrine', 1), (@q_id, 'b', 'Insulin', 0), (@q_id, 'c', 'Thyroxine', 0), (@q_id, 'd', 'Estrogen', 0);

-- Question 87
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which of the following is a primary lymphoid organ?', 'c', 'The bone marrow and thymus are primary lymphoid organs where lymphocytes are produced and mature.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Spleen', 0), (@q_id, 'b', 'Lymph node', 0), (@q_id, 'c', 'Thymus', 1), (@q_id, 'd', 'Tonsils', 0);

-- Question 88
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'A mutation that results in the replacement of a single amino acid in a protein is called a:', 'b', 'A missense mutation is a point mutation in which a single nucleotide change results in a codon that codes for a different amino acid.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Silent mutation', 0), (@q_id, 'b', 'Missense mutation', 1), (@q_id, 'c', 'Nonsense mutation', 0), (@q_id, 'd', 'Frameshift mutation', 0);

-- Question 89
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'The loss of water vapor from the aerial parts of a plant is known as:', 'a', 'Transpiration is the process of water movement through a plant and its evaporation from aerial parts, such as leaves and stems.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Transpiration', 1), (@q_id, 'b', 'Guttation', 0), (@q_id, 'c', 'Osmosis', 0), (@q_id, 'd', 'Imbibition', 0);

-- Question 90
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Research Methods' LIMIT 1), 'In statistics, the value that appears most frequently in a data set is the:', 'd', 'The mode is the most common value in a distribution, whereas the mean is the average and the median is the middle value.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Mean', 0), (@q_id, 'b', 'Median', 0), (@q_id, 'c', 'Variance', 0), (@q_id, 'd', 'Mode', 1);

-- Question 91
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'The predictable and orderly changes in the composition or structure of an ecological community over time is called:', 'c', 'Ecological succession involves the gradual replacement of one species by another until a stable climax community is reached.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Evolution', 0), (@q_id, 'b', 'Adaptation', 0), (@q_id, 'c', 'Succession', 1), (@q_id, 'd', 'Coevolution', 0);

-- Question 92
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which hormone is primarily responsible for lowering blood glucose levels?', 'b', 'Insulin, produced by the beta cells of the pancreas, facilitates the uptake of glucose by cells, thereby lowering blood sugar.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Glucagon', 0), (@q_id, 'b', 'Insulin', 1), (@q_id, 'c', 'Adrenaline', 0), (@q_id, 'd', 'Cortisol', 0);

-- Question 93
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'In the Polymerase Chain Reaction (PCR), the step where the temperature is lowered to allow primers to bind to the DNA template is:', 'a', 'Annealing is the second step of PCR (usually 50-65°C) where primers find their complementary sequences on the single-stranded DNA.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Annealing', 1), (@q_id, 'b', 'Denaturation', 0), (@q_id, 'c', 'Extension', 0), (@q_id, 'd', 'Termination', 0);

-- Question 94
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which of the following is a Gram-negative diplococcus that causes meningitis?', 'd', 'Neisseria meningitidis is a classic Gram-negative diplococcus responsible for bacterial meningitis.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Streptococcus pneumoniae', 0), (@q_id, 'b', 'Haemophilus influenzae', 0), (@q_id, 'c', 'Escherichia coli', 0), (@q_id, 'd', 'Neisseria meningitidis', 1);

-- Question 95
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Parasitology' LIMIT 1), 'The method of diagnosing Schistosoma haematobium is usually by finding eggs in the:', 'c', 'Unlike other Schistosoma species, S. haematobium adults live in the venous plexus of the bladder, so eggs are excreted in urine.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Stool', 0), (@q_id, 'b', 'Blood', 0), (@q_id, 'c', 'Urine', 1), (@q_id, 'd', 'Sputum', 0);

-- Question 96
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which of the following is the structural and functional unit of the kidney?', 'b', 'The nephron is responsible for filtering blood, reabsorbing nutrients, and excreting waste as urine.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Neuron', 0), (@q_id, 'b', 'Nephron', 1), (@q_id, 'c', 'Alveolus', 0), (@q_id, 'd', 'Hepatocyte', 0);

-- Question 97
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'The process of destroying all forms of microbial life, including bacterial spores, is called:', 'a', 'Sterilization is absolute; it eliminates all living microorganisms, whereas disinfection only reduces the number of pathogens.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Sterilization', 1), (@q_id, 'b', 'Disinfection', 0), (@q_id, 'c', 'Antisepsis', 0), (@q_id, 'd', 'Sanitization', 0);

-- Question 98
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'A person with Down syndrome has an extra copy of which chromosome?', 'c', 'Down syndrome is also known as Trisomy 21 because it is caused by the presence of three copies of chromosome 21.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Chromosome 13', 0), (@q_id, 'b', 'Chromosome 18', 0), (@q_id, 'c', 'Chromosome 21', 1), (@q_id, 'd', 'X Chromosome', 0);

-- Question 99
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'Which of the following is a primary consumer in a typical food chain?', 'b', 'Primary consumers are herbivores that feed directly on primary producers (plants).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Grass', 0), (@q_id, 'b', 'Grasshopper', 1), (@q_id, 'c', 'Frog', 0), (@q_id, 'd', 'Snake', 0);

-- Question 100
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Research Methods' LIMIT 1), 'A statement that describes a consistent and universal relationship in nature but does not explain why it occurs is a:', 'd', 'A scientific law (like the Law of Gravity) describes what happens under certain conditions without explaining the underlying mechanism.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Theory', 0), (@q_id, 'b', 'Hypothesis', 0), (@q_id, 'c', 'Observation', 0), (@q_id, 'd', 'Law', 1);

SET FOREIGN_KEY_CHECKS=1;
