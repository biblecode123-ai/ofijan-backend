-- GIS Exit Exam 2018 - Questions 31-40 (Batch 4)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'GIS Exit Exam 2018' LIMIT 1);

-- Question 31
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'Which of the following is a widely used open-source Desktop GIS software?', 'b', 'QGIS (Quantum GIS) is the leading free and open-source desktop GIS application, supporting numerous vector, raster, and database formats.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'ArcGIS Pro', 0), (@q_id, 'b', 'QGIS', 1), (@q_id, 'c', 'MapInfo', 0), (@q_id, 'd', 'Global Mapper', 0);

-- Question 32
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'The process of assigning geographic coordinates to an image or a dataset that lacks spatial reference is:', 'a', 'Georeferencing involves aligning unreferenced data (like a scanned paper map) to a known coordinate system using control points.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Georeferencing', 1), (@q_id, 'b', 'Projection', 0), (@q_id, 'c', 'Digitization', 0), (@q_id, 'd', 'Buffer', 0);

-- Question 33
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'A spatial analysis technique used to identify clusters of high or low values in a dataset is:', 'c', 'Hot Spot Analysis (Getis-Ord Gi*) calculates statistically significant spatial clusters of high values (hot spots) and low values (cold spots).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Overlay Analysis', 0), (@q_id, 'b', 'Buffering', 0), (@q_id, 'c', 'Hot Spot Analysis', 1), (@q_id, 'd', 'Interpolation', 0);

-- Question 34
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'Which part of the electromagnetic spectrum is commonly used in remote sensing to monitor vegetation health?', 'd', 'Near-Infrared (NIR) is strongly reflected by healthy chlorophyll, making it the primary band for calculating indices like NDVI.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'X-rays', 0), (@q_id, 'b', 'Ultraviolet', 0), (@q_id, 'c', 'Radio waves', 0), (@q_id, 'd', 'Near-Infrared (NIR)', 1);

-- Question 35
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), '"Completeness" in GIS data quality refers to:', 'b', 'Completeness measures whether all required features and attributes for a specific area and time are present in the dataset.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Geometric accuracy', 0), (@q_id, 'b', 'Presence of all required data', 1), (@q_id, 'c', 'Consistency of values', 0), (@q_id, 'd', 'Currentness of data', 0);

-- Question 36
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'Which of the following is a common map projection that preserves directions and shapes of small areas, but distorts size?', 'a', 'The Mercator projection is a conformal projection widely used for navigation because it represents lines of constant course as straight segments.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Mercator', 1), (@q_id, 'b', 'Peters', 0), (@q_id, 'c', 'Robinson', 0), (@q_id, 'd', 'Mollweide', 0);

-- Question 37
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'A "TIN" (Triangulated Irregular Network) is a vector-based representation of:', 'c', 'TINs represent surface morphology (elevation) using a network of non-overlapping triangles, allowing for varying levels of detail based on terrain complexity.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Land use classes', 0), (@q_id, 'b', 'Population density', 0), (@q_id, 'c', 'Surface elevation', 1), (@q_id, 'd', 'River networks', 0);

-- Question 38
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'In remote sensing, "Temporal Resolution" refers to:', 'd', 'Temporal resolution is the revisit time—the frequency with which a sensor captures imagery of the exact same location on Earth.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Pixel size', 0), (@q_id, 'b', 'Number of spectral bands', 0), (@q_id, 'c', 'Radiometric range', 0), (@q_id, 'd', 'Frequency of data collection', 1);

-- Question 39
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'The process of cleaning and organizing data to ensure it follows a specific structure and rules is:', 'b', 'Data normalization or standardization reduces redundancy and improves data integrity within a GIS database.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Data entry', 0), (@q_id, 'b', 'Data standardization', 1), (@q_id, 'c', 'Data visualization', 0), (@q_id, 'd', 'Data archiving', 0);

-- Question 40
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'Which analysis tool would you use to determine the shortest path between two points in a road network?', 'a', 'Network Analysis uses connectivity and impedance (like distance or travel time) to solve routing and allocation problems.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Network Analysis', 1), (@q_id, 'b', 'Proximity Analysis', 0), (@q_id, 'c', 'Point Pattern Analysis', 0), (@q_id, 'd', 'Viewshed Analysis', 0);

SET FOREIGN_KEY_CHECKS=1;
