-- GIS Exit Exam 2018 - Questions 91-100 (Batch 10)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'GIS Exit Exam 2018' LIMIT 1);

-- Question 91
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'A spatial interpolation method that assumes that things that are closer together are more alike than those that are farther apart is:', 'b', 'Inverse Distance Weighting (IDW) is a deterministic interpolation method based on the principle of spatial dependence, where the influence of a known point decreases with distance.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Kriging', 0), (@q_id, 'b', 'Inverse Distance Weighting (IDW)', 1), (@q_id, 'c', 'Spline', 0), (@q_id, 'd', 'Trend Surface', 0);

-- Question 92
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'Which of the following is a common application of "Synthetic Aperture Radar" (SAR)?', 'c', 'SAR is an active sensor that can penetrate clouds and smoke, making it ideal for monitoring floods, oil spills, and land deformation regardless of weather conditions.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Measuring leaf chlorophyll', 0), (@q_id, 'b', 'Estimating water temperature', 0), (@q_id, 'c', 'Monitoring through cloud cover', 1), (@q_id, 'd', 'Counting urban vehicles', 0);

-- Question 93
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'The "Interoperability" of GIS data refers to the ability to:', 'a', 'Interoperability allows different GIS software and systems to share, exchange, and use data seamlessly, often facilitated by open standards like those from the OGC.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Exchange data between different software', 1), (@q_id, 'b', 'Store data in a single file', 0), (@q_id, 'c', 'Encrypt sensitive data', 0), (@q_id, 'd', 'Automate data collection', 0);

-- Question 94
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'What is the "WMS" (Web Map Service) protocol used for?', 'd', 'WMS is an international standard for serving georeferenced map images (like PNG or JPEG) over the internet from a GIS database.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Editing vector data online', 0), (@q_id, 'b', 'Downloading raw satellite data', 0), (@q_id, 'c', 'Managing database users', 0), (@q_id, 'd', 'Serving map images over the web', 1);

-- Question 95
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'The process of converting raster data into vector data (points, lines, or polygons) is called:', 'b', 'Vectorization (or raster-to-vector conversion) involves tracing the edges of pixels to create discrete geometric shapes.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Digitization', 0), (@q_id, 'b', 'Vectorization', 1), (@q_id, 'c', 'Scanning', 0), (@q_id, 'd', 'Georeferencing', 0);

-- Question 96
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'An "Overlay Analysis" that combines two layers and keeps only the features that are common to both is a:', 'c', 'An Intersect operation performs a geometric "AND" to identify the spatial overlap between two datasets.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Union', 0), (@q_id, 'b', 'Identity', 0), (@q_id, 'c', 'Intersect', 1), (@q_id, 'd', 'Symmetrical Difference', 0);

-- Question 97
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'Which component of a GPS receiver is responsible for calculating the distance to a satellite?', 'a', 'The receiver calculates the "pseudo-range" by measuring the time delay between when a signal was sent by the satellite and when it was received.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The clock/oscillator', 1), (@q_id, 'b', 'The antenna', 0), (@q_id, 'c', 'The display screen', 0), (@q_id, 'd', 'The battery', 0);

-- Question 98
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'A "Foreign Key" in a database table is used to:', 'b', 'Foreign keys establish and enforce a link between data in two tables, typically pointing to the Primary Key of another table.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Uniquely identify a record', 0), (@q_id, 'b', 'Create a relationship between tables', 1), (@q_id, 'c', 'Sort the data alphabetically', 0), (@q_id, 'd', 'Calculate statistical means', 0);

-- Question 99
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'The "Radiometric Resolution" of a sensor refers to:', 'd', 'Radiometric resolution is the sensors ability to distinguish fine differences in energy (intensity); it is usually measured in bits (e.g., 8-bit, 11-bit, 16-bit).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Pixel size on the ground', 0), (@q_id, 'b', 'Revisit time', 0), (@q_id, 'c', 'Wavelength range', 0), (@q_id, 'd', 'Number of brightness levels (bit-depth)', 1);

-- Question 100
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'In cartography, "Small Scale" maps are typically used to show:', 'a', 'Small-scale maps (like a world atlas) cover very large geographic areas but provide very little local detail.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Continents or the whole world', 1), (@q_id, 'b', 'Individual street blocks', 0), (@q_id, 'c', 'A specific building site', 0), (@q_id, 'd', 'A local park layout', 0);

SET FOREIGN_KEY_CHECKS=1;
