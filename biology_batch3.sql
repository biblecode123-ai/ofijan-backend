-- Biology Exit Exam 2018 - Questions 41-60 (Batch 3 & 4)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Biology Exit Exam 2018' LIMIT 1);

-- Question 41
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'The Michaelis-Menten constant (Km) is defined as the substrate concentration at which the reaction velocity is:', 'b', 'Km represents the substrate concentration at which the reaction rate is exactly half of the maximum velocity (Vmax).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Equal to Vmax', 0), (@q_id, 'b', 'Half of Vmax', 1), (@q_id, 'c', 'One-fourth of Vmax', 0), (@q_id, 'd', 'Twice Vmax', 0);

-- Question 42
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'Which of the following is an example of active transport?', 'c', 'The Sodium-Potassium pump requires ATP to move ions against their concentration gradient, which is the hallmark of active transport.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Simple diffusion', 0), (@q_id, 'b', 'Facilitated diffusion', 0), (@q_id, 'c', 'Sodium-potassium pump', 1), (@q_id, 'd', 'Osmosis', 0);

-- Question 43
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'The IMViC tests are a group of individual tests used to identify organisms in which family?', 'a', 'The IMViC series (Indole, Methyl Red, Voges-Proskauer, and Citrate) is specifically designed to differentiate members of the Enterobacteriaceae family.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Enterobacteriaceae', 1), (@q_id, 'b', 'Bacillaceae', 0), (@q_id, 'c', 'Micrococcaceae', 0), (@q_id, 'd', 'Pseudomonadaceae', 0);

-- Question 44
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Parasitology' LIMIT 1), 'Which of the following is the definitive host for Toxoplasma gondii?', 'd', 'Members of the cat family (Felidae) are the only definitive hosts in which the parasite can undergo sexual reproduction.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Human', 0), (@q_id, 'b', 'Dog', 0), (@q_id, 'c', 'Pig', 0), (@q_id, 'd', 'Cat', 1);

-- Question 45
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'In an X-linked recessive inheritance, a carrier mother and an unaffected father have what probability of having an affected son?', 'b', 'There is a 50% chance that any son born to a carrier mother will inherit the affected X chromosome.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', '25%', 0), (@q_id, 'b', '50%', 1), (@q_id, 'c', '75%', 0), (@q_id, 'd', '100%', 0);

-- Question 46
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which of the following molecules is the "energy currency" of the cell?', 'a', 'Adenosine triphosphate (ATP) is the primary molecule used by cells to store and transfer energy for metabolism.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'ATP', 1), (@q_id, 'b', 'DNA', 0), (@q_id, 'c', 'RNA', 0), (@q_id, 'd', 'Glucose', 0);

-- Question 47
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'The purpose of the Durham tube in a fermentation broth is to:', 'c', 'Durham tubes are small inverted tubes used to detect and trap gas production during the fermentation process.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Measure pH changes', 0), (@q_id, 'b', 'Sterilize the medium', 0), (@q_id, 'c', 'Detect gas production', 1), (@q_id, 'd', 'Prevent contamination', 0);

-- Question 48
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'In a food chain, which level typically contains the least amount of energy?', 'd', 'According to the 10% rule, energy is lost at each trophic level; therefore, the highest level (top predators) contains the least energy.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Primary producers', 0), (@q_id, 'b', 'Primary consumers', 0), (@q_id, 'c', 'Secondary consumers', 0), (@q_id, 'd', 'Tertiary consumers', 1);

-- Question 49
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Research Methods' LIMIT 1), 'Which section of a research paper provides a summary of the entire study including the purpose, methods, and results?', 'b', 'The Abstract is a concise summary that allows readers to quickly understand the core of the research paper.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Introduction', 0), (@q_id, 'b', 'Abstract', 1), (@q_id, 'c', 'Methodology', 0), (@q_id, 'd', 'Discussion', 0);

-- Question 50
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which of the following is used to test for the production of the enzyme catalase?', 'a', 'Hydrogen peroxide (H2O2) is added to a bacterial colony; the production of bubbles (oxygen) indicates a positive catalase test.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Hydrogen peroxide', 1), (@q_id, 'b', 'Kovac''s reagent', 0), (@q_id, 'c', 'Methyl red', 0), (@q_id, 'd', 'Crystal violet', 0);

-- Question 51
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which of the following is the primary site of protein synthesis in a eukaryotic cell?', 'c', 'Ribosomes are the cellular structures where translation occurs, translating mRNA sequences into polypeptide chains.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Nucleus', 0), (@q_id, 'b', 'Golgi apparatus', 0), (@q_id, 'c', 'Ribosome', 1), (@q_id, 'd', 'Lysosome', 0);

-- Question 52
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'In DNA sequencing, the Sanger method relies on the use of:', 'b', 'Dideoxynucleotide triphosphates (ddNTPs) act as chain terminators because they lack the 3''-OH group necessary for forming phosphodiester bonds.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'dNTPs', 0), (@q_id, 'b', 'ddNTPs', 1), (@q_id, 'c', 'RNA primers', 0), (@q_id, 'd', 'DNA ligase', 0);

-- Question 53
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which of the following is a selective and differential medium used to isolate coliforms?', 'a', 'Eosin Methylene Blue (EMB) agar inhibits Gram-positive growth (selective) and differentiates lactose fermenters like E. coli (differential).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'EMB agar', 1), (@q_id, 'b', 'Nutrient agar', 0), (@q_id, 'c', 'Blood agar', 0), (@q_id, 'd', 'Chocolate agar', 0);

-- Question 54
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'The process by which nitrogen gas (N2) is converted into ammonia (NH3) is known as:', 'd', 'Nitrogen fixation is the process, often performed by bacteria like Rhizobium, that makes atmospheric nitrogen available to organic systems.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Nitrification', 0), (@q_id, 'b', 'Denitrification', 0), (@q_id, 'c', 'Ammonification', 0), (@q_id, 'd', 'Nitrogen fixation', 1);

-- Question 55
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Parasitology' LIMIT 1), 'Which parasite causes "River Blindness"?', 'c', 'Onchocerca volvulus is a nematode transmitted by blackflies that leads to severe skin irritation and visual impairment.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Ascaris lumbricoides', 0), (@q_id, 'b', 'Taenia saginata', 0), (@q_id, 'c', 'Onchocerca volvulus', 1), (@q_id, 'd', 'Giardia lamblia', 0);

-- Question 56
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'During glycolysis, a single molecule of glucose is broken down into two molecules of:', 'b', 'Glycolysis is the metabolic pathway that converts glucose into two molecules of pyruvate.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Lactate', 0), (@q_id, 'b', 'Pyruvate', 1), (@q_id, 'c', 'Acetyl-CoA', 0), (@q_id, 'd', 'Citrate', 0);

-- Question 57
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'Which of the following describes an organism with two different alleles for a specific gene?', 'a', 'Heterozygous refers to having one dominant and one recessive allele (e.g., Aa) for a particular trait.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Heterozygous', 1), (@q_id, 'b', 'Homozygous', 0), (@q_id, 'c', 'Hemizygous', 0), (@q_id, 'd', 'Phenotype', 0);

-- Question 58
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'A group of individuals of the same species living in a particular area is called a:', 'c', 'In ecological hierarchy, a population consists of conspecific individuals in a shared geographic location.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Community', 0), (@q_id, 'b', 'Ecosystem', 0), (@q_id, 'c', 'Population', 1), (@q_id, 'd', 'Biosphere', 0);

-- Question 59
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which of the following is the standard temperature and time for pasteurization using the HTST method?', 'b', 'High-Temperature Short-Time (HTST) pasteurization typically requires 72°C for 15 seconds.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', '63°C for 30 minutes', 0), (@q_id, 'b', '72°C for 15 seconds', 1), (@q_id, 'c', '140°C for 3 seconds', 0), (@q_id, 'd', '100°C for 1 minute', 0);

-- Question 60
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Research Methods' LIMIT 1), 'The degree to which a research tool produces stable and consistent results is called:', 'a', 'Reliability refers to the consistency of a measure, whereas validity refers to the accuracy of the measure.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Reliability', 1), (@q_id, 'b', 'Validity', 0), (@q_id, 'c', 'Precision', 0), (@q_id, 'd', 'Bias', 0);

SET FOREIGN_KEY_CHECKS=1;
