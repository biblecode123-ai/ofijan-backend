-- GIS Exit Exam 2018 - Questions 81-90 (Batch 9)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'GIS Exit Exam 2018' LIMIT 1);

-- Question 81
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'The ethical responsibility of a GIS professional regarding data privacy includes:', 'b', 'GIS professionals must ensure that spatial data does not violate individual privacy, especially when dealing with sensitive information like health records or exact home locations.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Sharing all data publicly', 0), (@q_id, 'b', 'Protecting sensitive location information', 1), (@q_id, 'c', 'Ignoring data source errors', 0), (@q_id, 'd', 'Deleting all metadata', 0);

-- Question 82
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'In GIS, "Precision" refers to:', 'c', 'Precision is the level of detail or the number of decimal places used in a measurement, whereas accuracy is how close that measurement is to the true value.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Closeness to the true value', 0), (@q_id, 'b', 'The age of the data', 0), (@q_id, 'c', 'Consistency and level of detail in measurements', 1), (@q_id, 'd', 'The size of the map', 0);

-- Question 83
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'A "Digital Surface Model" (DSM) differs from a "Digital Elevation Model" (DEM) because it includes:', 'a', 'A DSM captures the natural and built features on the Earths surface (like trees and buildings), while a DEM represents the bare ground (topography) only.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Buildings and vegetation', 1), (@q_id, 'b', 'Only the bare Earth terrain', 0), (@q_id, 'c', 'Political boundaries', 0), (@q_id, 'd', 'Ocean currents', 0);

-- Question 84
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'Which satellite sensor is specifically designed for high-resolution commercial Earth observation?', 'd', 'WorldView-3 is a high-resolution commercial satellite capable of capturing imagery with a spatial resolution of 0.31 meters.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'MODIS', 0), (@q_id, 'b', 'Landsat 8', 0), (@q_id, 'c', 'Sentinel-2', 0), (@q_id, 'd', 'WorldView-3', 1);

-- Question 85
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'What is the result of a "Boolean AND" operation in a raster overlay analysis?', 'b', 'A Boolean AND operation (Intersection) returns a value of 1 only where all input criteria are met simultaneously.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The average of all input values', 0), (@q_id, 'b', 'Areas where all criteria are true', 1), (@q_id, 'c', 'Areas where at least one criterion is true', 0), (@q_id, 'd', 'The sum of all input values', 0);

-- Question 86
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'The "Geoid" is a model of the Earth based on:', 'c', 'The Geoid is a model of global mean sea level that is used to measure precise surface elevations, influenced by the Earths gravity.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A perfect sphere', 0), (@q_id, 'b', 'A simple ellipsoid', 0), (@q_id, 'c', 'Earth’s gravity and mean sea level', 1), (@q_id, 'd', 'Topographic peaks', 0);

-- Question 87
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'Which map scale is considered "Large Scale"?', 'a', 'Large-scale maps (e.g., 1:1,000) show a small area with a high level of detail, whereas small-scale maps (1:1,000,000) show large areas with less detail.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', '1:5,000', 1), (@q_id, 'b', '1:250,000', 0), (@q_id, 'c', '1:1,000,000', 0), (@q_id, 'd', '1:5,000,000', 0);

-- Question 88
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'A "Primary Key" in a database table must be:', 'b', 'A primary key must contain unique values for every row and cannot contain null values, ensuring each record can be uniquely identified.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A text field', 0), (@q_id, 'b', 'Unique and non-null', 1), (@q_id, 'c', 'The same for every row', 0), (@q_id, 'd', 'A foreign key', 0);

-- Question 89
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'In LiDAR data, "Point Cloud" refers to:', 'd', 'A point cloud is a massive collection of 3D points (X, Y, Z) generated by a laser scanner, representing the external surface of objects.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A raster image', 0), (@q_id, 'b', 'A set of lines', 0), (@q_id, 'c', 'A database of names', 0), (@q_id, 'd', 'A set of 3D coordinates', 1);

-- Question 90
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'The spatial analysis operation that identifies areas of influence around a point, line, or polygon is:', 'a', 'Buffering creates a zone of a specified distance around a geometric feature to analyze its immediate surroundings.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Buffering', 1), (@q_id, 'b', 'Clipping', 0), (@q_id, 'c', 'Intersecting', 0), (@q_id, 'd', 'Merging', 0);

SET FOREIGN_KEY_CHECKS=1;
