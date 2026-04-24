-- GIS Exit Exam 2018 - Questions 61-70 (Batch 7)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'GIS Exit Exam 2018' LIMIT 1);

-- Question 61
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'Which of the following is a common vector file format used for web-based mapping and data exchange?', 'c', 'GeoJSON is a lightweight, text-based format for encoding geographic data structures, widely used in web applications.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'DWG', 0), (@q_id, 'b', 'TIFF', 0), (@q_id, 'c', 'GeoJSON', 1), (@q_id, 'd', 'BMP', 0);

-- Question 62
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'A statistical measure used to determine the degree of spatial autocorrelation in a dataset is:', 'a', 'Moran’s I is a classic spatial statistic used to measure how much a feature is similar to its neighbors across a space.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Moran’s I', 1), (@q_id, 'b', 'P-value', 0), (@q_id, 'c', 'Z-score', 0), (@q_id, 'd', 'R-squared', 0);

-- Question 63
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'A satellite that orbits the Earth at the same rate the Earth rotates, appearing stationary over a fixed point, is in:', 'b', 'Geostationary orbits are essential for weather monitoring and communications because they provide continuous coverage of a specific region.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Sun-synchronous orbit', 0), (@q_id, 'b', 'Geostationary orbit', 1), (@q_id, 'c', 'Polar orbit', 0), (@q_id, 'd', 'Elliptical orbit', 0);

-- Question 64
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'The "Dissolve" tool in GIS is used to:', 'd', 'Dissolving aggregates features based on a specific attribute, removing the boundaries between adjacent polygons that share the same value.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Split a single feature into many', 0), (@q_id, 'b', 'Change the coordinate system', 0), (@q_id, 'c', 'Increase the number of vertices', 0), (@q_id, 'd', 'Combine adjacent features with the same attribute', 1);

-- Question 65
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'The UTM (Universal Transverse Mercator) system divides the Earth into how many longitudinal zones?', 'c', 'The UTM system uses 60 zones, each 6 degrees of longitude wide, to provide a high-accuracy projected coordinate system globally.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', '24', 0), (@q_id, 'b', '36', 0), (@q_id, 'c', '60', 1), (@q_id, 'd', '180', 0);

-- Question 66
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'Which of the following is a primary disadvantage of the "Raster" data model?', 'a', 'Raster files can become extremely large as resolution increases, and they often suffer from "stair-stepping" aliasing at edges.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Large file sizes and data redundancy', 1), (@q_id, 'b', 'Inability to store continuous data', 0), (@q_id, 'c', 'Complex topological structure', 0), (@q_id, 'd', 'Difficult to display on screens', 0);

-- Question 67
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'The process of removing atmospheric effects (like haze) from satellite imagery is called:', 'b', 'Atmospheric correction ensures that the spectral values in an image represent the actual reflectance of the Earth’s surface.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Geometric correction', 0), (@q_id, 'b', 'Atmospheric correction', 1), (@q_id, 'c', 'Radiometric calibration', 0), (@q_id, 'd', 'Image enhancement', 0);

-- Question 68
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'In a GIS database, "Cardinality" refers to:', 'c', 'Cardinality describes the numeric relationship between records in joined or related tables (e.g., 1:1, 1:N, M:N).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'The direction of a line', 0), (@q_id, 'b', 'The number of colors in a map', 0), (@q_id, 'c', 'The numerical relationship between records', 1), (@q_id, 'd', 'The size of a database file', 0);

-- Question 69
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'What is the standard North arrow orientation for most conventional maps?', 'a', 'By convention, maps are oriented so that North is at the top of the page unless otherwise specified.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Top of the map', 1), (@q_id, 'b', 'Bottom of the map', 0), (@q_id, 'c', 'Left of the map', 0), (@q_id, 'd', 'Right of the map', 0);

-- Question 70
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'A "Spatial Join" differs from an attribute join because it links tables based on:', 'd', 'Spatial joins use location and geometric overlap (e.g., "contains" or "within") rather than a common text or numeric ID.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Primary keys', 0), (@q_id, 'b', 'Alphabetical order', 0), (@q_id, 'c', 'Creation date', 0), (@q_id, 'd', 'Relative geographic location', 1);

SET FOREIGN_KEY_CHECKS=1;
