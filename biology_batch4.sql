-- Biology Exit Exam 2018 - Questions 61-80 (Batch 4 & 5)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'Biology Exit Exam 2018' LIMIT 1);

-- Question 61
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'The process by which unrelated species evolve similar traits due to similar environmental pressures is called:', 'c', 'Convergent evolution occurs when different lineages evolve analogous structures, like the wings of birds and insects, in response to similar habitats.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Divergent evolution', 0), (@q_id, 'b', 'Coevolution', 0), (@q_id, 'c', 'Convergent evolution', 1), (@q_id, 'd', 'Adaptive radiation', 0);

-- Question 62
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which of the following molecules acts as a competitive inhibitor by binding to the active site of an enzyme?', 'b', 'Competitive inhibitors resemble the substrate and compete for the same active site, effectively increasing the Km of the reaction.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Allosteric inhibitor', 0), (@q_id, 'b', 'Competitive inhibitor', 1), (@q_id, 'c', 'Non-competitive inhibitor', 0), (@q_id, 'd', 'Coenzyme', 0);

-- Question 63
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which of the following is a symptom of a systemic infection caused by endotoxins?', 'a', 'Endotoxins (Lipid A) from Gram-negative bacteria can trigger a widespread inflammatory response, often leading to high fever.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Fever', 1), (@q_id, 'b', 'Local swelling', 0), (@q_id, 'c', 'Redness', 0), (@q_id, 'd', 'Itching', 0);

-- Question 64
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Parasitology' LIMIT 1), 'The intermediate host for Schistosoma mansoni is a:', 'd', 'Schistosoma mansoni requires specific freshwater snails (Biomphalaria) to complete its life cycle before infecting humans.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Fish', 0), (@q_id, 'b', 'Mosquito', 0), (@q_id, 'c', 'Pig', 0), (@q_id, 'd', 'Snail', 1);

-- Question 65
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'In humans, a woman who is colorblind (X-linked recessive) must have inherited the gene from:', 'c', 'For a female to be colorblind, she must be homozygous recessive, meaning she inherited one affected X from her mother and one from her father.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Only her mother', 0), (@q_id, 'b', 'Only her father', 0), (@q_id, 'c', 'Both her mother and father', 1), (@q_id, 'd', 'Only her maternal grandfather', 0);

-- Question 66
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'Which of the following is a primary greenhouse gas responsible for global warming?', 'b', 'Carbon dioxide (CO2) is a major greenhouse gas that traps heat in the atmosphere, contributing significantly to the greenhouse effect.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Oxygen', 0), (@q_id, 'b', 'Carbon dioxide', 1), (@q_id, 'c', 'Nitrogen', 0), (@q_id, 'd', 'Argon', 0);

-- Question 67
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'The test used to determine the susceptibility of a bacterium to various antibiotics is the:', 'a', 'The Kirby-Bauer disc diffusion method measures the zone of inhibition to determine if a bacterium is sensitive or resistant to an antibiotic.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Kirby-Bauer test', 1), (@q_id, 'b', 'Gram stain', 0), (@q_id, 'c', 'Catalase test', 0), (@q_id, 'd', 'Widal test', 0);

-- Question 68
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'In eukaryotic cells, the Krebs cycle occurs in the:', 'd', 'While glycolysis happens in the cytosol, the Krebs cycle (Citric Acid Cycle) takes place within the mitochondrial matrix.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Nucleus', 0), (@q_id, 'b', 'Ribosome', 0), (@q_id, 'c', 'Cytoplasm', 0), (@q_id, 'd', 'Mitochondria', 1);

-- Question 69
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'An organism that can make its own food using sunlight is called a:', 'a', 'Photoautotrophs, such as plants and algae, convert light energy into chemical energy through photosynthesis.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Photoautotroph', 1), (@q_id, 'b', 'Chemoautotroph', 0), (@q_id, 'c', 'Heterotroph', 0), (@q_id, 'd', 'Saprophyte', 0);

-- Question 70
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Research Methods' LIMIT 1), 'A double-blind study is used in research to eliminate:', 'c', 'In a double-blind study, neither the participants nor the researchers know who is receiving the treatment, which prevents bias in the results.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Standard deviation', 0), (@q_id, 'b', 'Sampling error', 0), (@q_id, 'c', 'Experimenter and participant bias', 1), (@q_id, 'd', 'Variable manipulation', 0);

-- Question 71
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'Which of the following is a second messenger in many cell signaling pathways?', 'b', 'Cyclic AMP (cAMP) is a common second messenger used for intracellular signal transduction, such as transferring into cells the effects of hormones like glucagon.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'ATP', 0), (@q_id, 'b', 'cAMP', 1), (@q_id, 'c', 'Glucose', 0), (@q_id, 'd', 'DNA', 0);

-- Question 72
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'The exchange of genetic material between non-sister chromatids of homologous chromosomes occurs during:', 'a', 'Crossing over occurs during Prophase I of meiosis, increasing genetic diversity in the resulting gametes.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Prophase I', 1), (@q_id, 'b', 'Metaphase I', 0), (@q_id, 'c', 'Prophase II', 0), (@q_id, 'd', 'Anaphase I', 0);

-- Question 73
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which of the following is the most common cause of urinary tract infections (UTIs)?', 'c', 'Escherichia coli (E. coli) is responsible for the vast majority of community-acquired UTIs.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Staphylococcus aureus', 0), (@q_id, 'b', 'Proteus mirabilis', 0), (@q_id, 'c', 'Escherichia coli', 1), (@q_id, 'd', 'Klebsiella pneumoniae', 0);

-- Question 74
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'The maximum rate at which a population could increase under ideal conditions is known as its:', 'd', 'Biotic potential is the unrestricted growth of populations resulting in the maximum growth rate.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Carrying capacity', 0), (@q_id, 'b', 'Environmental resistance', 0), (@q_id, 'c', 'Logistic growth', 0), (@q_id, 'd', 'Biotic potential', 1);

-- Question 75
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Parasitology' LIMIT 1), 'Which of the following parasites is known to cause rectal prolapse in heavy infections?', 'b', 'Trichuris trichiura (whipworm) can cause rectal prolapse, especially in children with high worm burdens.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Enterobius vermicularis', 0), (@q_id, 'b', 'Trichuris trichiura', 1), (@q_id, 'c', 'Strongyloides stercoralis', 0), (@q_id, 'd', 'Necator americanus', 0);

-- Question 76
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), 'The base pairing rule in DNA (A=T and G=C) was first discovered by:', 'a', 'Erwin Chargaff discovered that the amounts of adenine and thymine are equal, as are the amounts of cytosine and guanine.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Erwin Chargaff', 1), (@q_id, 'b', 'Rosalind Franklin', 0), (@q_id, 'c', 'James Watson', 0), (@q_id, 'd', 'Francis Crick', 0);

-- Question 77
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Genetics' LIMIT 1), 'An individual with the genotype XXY has which of the following conditions?', 'c', 'Klinefelter syndrome is characterized by the presence of an extra X chromosome in a male.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Turner syndrome', 0), (@q_id, 'b', 'Down syndrome', 0), (@q_id, 'c', 'Klinefelter syndrome', 1), (@q_id, 'd', 'Edwards syndrome', 0);

-- Question 78
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Ecology' LIMIT 1), 'In an ecosystem, organisms that break down dead organic matter into simpler inorganic compounds are:', 'd', 'Decomposers (like fungi and bacteria) play a vital role in nutrient cycling by breaking down dead material.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Herbivores', 0), (@q_id, 'b', 'Carnivores', 0), (@q_id, 'c', 'Omnivores', 0), (@q_id, 'd', 'Decomposers', 1);

-- Question 79
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Microbiology' LIMIT 1), 'Which of the following is a characteristic feature of a virus?', 'b', 'Viruses are obligate intracellular parasites, meaning they can only replicate inside a living host cell.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Presence of mitochondria', 0), (@q_id, 'b', 'Obligate intracellular parasite', 1), (@q_id, 'c', 'Capability of independent growth', 0), (@q_id, 'd', 'Possession of both DNA and RNA', 0);

-- Question 80
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Research Methods' LIMIT 1), 'A variable that is kept constant in an experiment to ensure that only the independent variable is being tested is called a:', 'c', 'Control variables are essential to ensure that the results of an experiment are due only to the manipulation of the independent variable.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Dependent variable', 0), (@q_id, 'b', 'Independent variable', 0), (@q_id, 'c', 'Control variable', 1), (@q_id, 'd', 'Random variable', 0);

SET FOREIGN_KEY_CHECKS=1;
