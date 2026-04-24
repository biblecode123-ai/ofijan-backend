-- GIS Exit Exam 2018 - Questions 71-80 (Batch 8)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'GIS Exit Exam 2018' LIMIT 1);

-- Question 71
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'Which map scale is considered a "Large Scale" map?', 'a', 'A large-scale map (e.g., 1:5,000) shows a small area with high detail, whereas a small-scale map (e.g., 1:250,000) shows a large area with less detail.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', '1:5,000', 1), (@q_id, 'b', '1:50,000', 0), (@q_id, 'c', '1:500,000', 0), (@q_id, 'd', '1:5,000,000', 0);

-- Question 72
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'The "FGDC" (Federal Geographic Data Committee) is primarily known for developing standards for:', 'b', 'The FGDC is responsible for the Content Standard for Digital Geospatial Metadata (CSDGM), ensuring data documentation is consistent.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Coordinate systems', 0), (@q_id, 'b', 'Geospatial metadata', 1), (@q_id, 'c', 'Satellite orbits', 0), (@q_id, 'd', 'Hardware components', 0);

-- Question 73
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'What does the acronym "LiDAR" stand for?', 'c', 'Light Detection and Ranging (LiDAR) is an active remote sensing technology that uses laser pulses to measure distances and create high-resolution 3D models.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Light Imaging and Data Recording', 0), (@q_id, 'b', 'Laser Infrared Detection and Ranging', 0), (@q_id, 'c', 'Light Detection and Ranging', 1), (@q_id, 'd', 'Linear Detection and Reflectance', 0);

-- Question 74
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'In spatial analysis, "Interpolation" is used to:', 'd', 'Interpolation predicts values for cells in a raster from a limited number of sample data points, commonly used for elevation or rainfall surfaces.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Reclassify data', 0), (@q_id, 'b', 'Buffer a point', 0), (@q_id, 'c', 'Calculate slope', 0), (@q_id, 'd', 'Predict unknown values from known points', 1);

-- Question 75
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'Which topological rule ensures that there are no gaps or overlaps between adjacent polygons?', 'b', 'The "Must Not Have Gaps" and "Must Not Overlap" rules are critical for maintaining the integrity of parcel or administrative boundary data.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Connectivity', 0), (@q_id, 'b', 'Adjacency', 1), (@q_id, 'c', 'Containment', 0), (@q_id, 'd', 'Proximity', 0);

-- Question 76
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'A "Hyperspectral" sensor is characterized by:', 'a', 'Hyperspectral sensors collect data in hundreds of very narrow, contiguous spectral bands, allowing for the identification of specific materials.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Hundreds of narrow spectral bands', 1), (@q_id, 'b', 'Only three bands (RGB)', 0), (@q_id, 'c', 'High temporal resolution only', 0), (@q_id, 'd', 'Low spatial resolution', 0);

-- Question 77
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'The height of a point measured relative to a mathematical model of the Earth (the ellipsoid) is the:', 'c', 'Ellipsoidal height is measured along the normal to the ellipsoid, whereas orthometric height is measured relative to the geoid (sea level).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Orthometric height', 0), (@q_id, 'b', 'Geoid height', 0), (@q_id, 'c', 'Ellipsoidal height', 1), (@q_id, 'd', 'Topographic height', 0);

-- Question 78
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'A "Small-scale" map would be most appropriate for showing:', 'd', 'Small-scale maps cover vast areas like entire continents or the whole world, offering a generalized view of geography.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A city park', 0), (@q_id, 'b', 'A residential neighborhood', 0), (@q_id, 'c', 'A university campus', 0), (@q_id, 'd', 'The entire world', 1);

-- Question 79
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'A "Database Index" is used primarily to:', 'b', 'Indices are data structures that improve the speed of data retrieval operations on a database table at the cost of additional storage.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Secure the data', 0), (@q_id, 'b', 'Speed up data queries', 1), (@q_id, 'c', 'Compress the file size', 0), (@q_id, 'd', 'Generate metadata', 0);

-- Question 80
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'Which of the following is a "Local" operation in raster analysis?', 'a', 'Local operations compute a daily output value for each cell as a function of the value(s) for that same cell location in the input layers.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Cell-by-cell mathematical calculation', 1), (@q_id, 'b', 'Calculation within a neighborhood window', 0), (@q_id, 'c', 'Calculation based on an entire zone', 0), (@q_id, 'd', 'Calculation for the whole raster extent', 0);

SET FOREIGN_KEY_CHECKS=1;
