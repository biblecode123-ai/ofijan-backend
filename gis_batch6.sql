-- GIS Exit Exam 2018 - Questions 51-60 (Batch 6)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'GIS Exit Exam 2018' LIMIT 1);

-- Question 51
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'A data structure that represents a surface as a set of contiguous, non-overlapping triangles is a:', 'c', 'A Triangulated Irregular Network (TIN) uses triangular facets to model terrain, efficiently handling areas with varying levels of topographic detail.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Grid', 0), (@q_id, 'b', 'Raster', 0), (@q_id, 'c', 'TIN', 1), (@q_id, 'd', 'Lattice', 0);

-- Question 52
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'Which of the following describes "Spectral Resolution" in remote sensing?', 'a', 'Spectral resolution refers to the ability of a sensor to define fine wavelength intervals; the more bands a sensor has, the higher its spectral resolution.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The number and width of spectral bands', 1), (@q_id, 'b', 'The size of the smallest pixel', 0), (@q_id, 'c', 'The frequency of data capture', 0), (@q_id, 'd', 'The bit-depth of the data', 0);

-- Question 53
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'The use of different symbol sizes to represent the magnitude of a variable at specific points is called:', 'b', 'Proportional (or graduated) symbols change in size based on the attribute value, such as larger circles representing cities with higher populations.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Choropleth mapping', 0), (@q_id, 'b', 'Proportional symbol mapping', 1), (@q_id, 'c', 'Isopleth mapping', 0), (@q_id, 'd', 'Dot mapping', 0);

-- Question 54
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'A "Projected Coordinate System" is always based on a:', 'd', 'Every projected system (2D) must be derived from a Geographic Coordinate System (3D), which provides the underlying spherical coordinates and datum.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Map scale', 0), (@q_id, 'b', 'Topographic map', 0), (@q_id, 'c', 'Digital Elevation Model', 0), (@q_id, 'd', 'Geographic Coordinate System', 1);

-- Question 55
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'What is the primary goal of "Suitability Analysis" in GIS?', 'a', 'Suitability analysis (or land-use suitability) involves weighing and overlaying multiple criteria to find the best location for a specific purpose.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'To identify the best location for a task', 1), (@q_id, 'b', 'To calculate the volume of a stockpile', 0), (@q_id, 'c', 'To correct image distortion', 0), (@q_id, 'd', 'To create a 3D fly-through', 0);

-- Question 56
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'The "NDVI" (Normalized Difference Vegetation Index) is calculated using which two spectral bands?', 'c', 'NDVI uses the Red and Near-Infrared (NIR) bands to quantify vegetation greenness based on how plants reflect and absorb these wavelengths.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Blue and Green', 0), (@q_id, 'b', 'Red and Blue', 0), (@q_id, 'c', 'Red and Near-Infrared', 1), (@q_id, 'd', 'Green and Shortwave Infrared', 0);

-- Question 57
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'A "Join" operation in a GIS database links two tables based on a:', 'b', 'Joins require a common attribute field (key) present in both tables to append the data from one table to another.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Coordinate pair', 0), (@q_id, 'b', 'Common attribute field', 1), (@q_id, 'c', 'Spatial buffer', 0), (@q_id, 'd', 'Metadata tag', 0);

-- Question 58
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'Which of the following is a "Secondary" data collection method?', 'd', 'Secondary data collection involves using existing sources like digitized historical maps, whereas GPS surveys or direct sensors are primary sources.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'GPS field measurement', 0), (@q_id, 'b', 'Satellite imagery', 0), (@q_id, 'c', 'Airborne LiDAR', 0), (@q_id, 'd', 'Digitizing existing paper maps', 1);

-- Question 59
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'In map design, "Visual Hierarchy" refers to:', 'a', 'Visual hierarchy is the arrangement of map elements to guide the viewer’s attention toward the most important information first.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The order in which map elements are perceived', 1), (@q_id, 'b', 'The precision of coordinates', 0), (@q_id, 'c', 'The file size of the map', 0), (@q_id, 'd', 'The number of layers used', 0);

-- Question 60
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'Which data model is generally more efficient for performing complex pathfinding and network analysis?', 'b', 'The vector data model is superior for networks because it explicitly stores topology and connectivity between points and lines.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Raster data model', 0), (@q_id, 'b', 'Vector data model', 1), (@q_id, 'c', 'Object-oriented model', 0), (@q_id, 'd', 'Hierarchical model', 0);

SET FOREIGN_KEY_CHECKS=1;
