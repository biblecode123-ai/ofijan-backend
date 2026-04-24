-- GIS Exit Exam 2018 - Questions 101-110 (Batch 11)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'GIS Exit Exam 2018' LIMIT 1);

-- Question 101
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'The ability to access GIS software and data over the internet without local installation is known as:', 'b', 'Cloud GIS (or SaaS) allows users to perform spatial analysis and mapping through a web browser, utilizing remote server resources.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Desktop GIS', 0), (@q_id, 'b', 'Cloud GIS', 1), (@q_id, 'c', 'Mainframe GIS', 0), (@q_id, 'd', 'Mobile GIS', 0);

-- Question 102
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'Which of the following is a standardized format for exchanging metadata?', 'c', 'The ISO 19115 standard is the international benchmark for geographic metadata, ensuring consistency in how spatial data is described.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'JPEG', 0), (@q_id, 'b', 'MP3', 0), (@q_id, 'c', 'ISO 19115', 1), (@q_id, 'd', 'HTML5', 0);

-- Question 103
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'An "Attribute" in a GIS dataset represents:', 'a', 'Attributes are non-spatial characteristics or descriptions of a geographic feature, stored in the columns of an attribute table.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A characteristic of a feature', 1), (@q_id, 'b', 'The X,Y coordinate pair', 0), (@q_id, 'c', 'The map projection used', 0), (@q_id, 'd', 'The file size', 0);

-- Question 104
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'What is the primary purpose of a "Cost Path" analysis?', 'd', 'Cost Path analysis calculates the least-expensive way (in terms of distance, time, or money) to travel between locations across a cost surface.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'To map soil types', 0), (@q_id, 'b', 'To find the highest elevation', 0), (@q_id, 'c', 'To identify political borders', 0), (@q_id, 'd', 'To find the least-cost route', 1);

-- Question 105
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'Which type of resolution refers to the smallest difference in energy that a remote sensing instrument can detect?', 'b', 'Radiometric resolution defines the bit-depth of an image; for example, an 11-bit sensor can distinguish 2,048 levels of brightness.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Spatial resolution', 0), (@q_id, 'b', 'Radiometric resolution', 1), (@q_id, 'c', 'Temporal resolution', 0), (@q_id, 'd', 'Spectral resolution', 0);

-- Question 106
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'A "Vertical Datum" is used specifically to measure:', 'a', 'While horizontal datums handle lat/long, vertical datums provide a reference surface (like mean sea level) for measuring elevation or altitude.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Elevation or depth', 1), (@q_id, 'b', 'Longitude', 0), (@q_id, 'c', 'Compass bearing', 0), (@q_id, 'd', 'Population density', 0);

-- Question 107
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'In a "Choropleth Map," data is typically grouped into classes using:', 'c', 'Classification methods like Natural Breaks (Jenks), Quantile, or Equal Interval are used to group continuous data into discrete map categories.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Random sampling', 0), (@q_id, 'b', 'Data encryption', 0), (@q_id, 'c', 'Classification methods', 1), (@q_id, 'd', 'Image stretching', 0);

-- Question 108
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'Which of the following is an example of "Volunteered Geographic Information" (VGI)?', 'b', 'OpenStreetMap (OSM) is the most prominent example of VGI, where citizens collaboratively create and maintain global geographic data.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Google Earth imagery', 0), (@q_id, 'b', 'OpenStreetMap data', 1), (@q_id, 'c', 'A government census', 0), (@q_id, 'd', 'Military topography', 0);

-- Question 109
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'The "Clip" tool is used to:', 'd', 'Clipping acts like a cookie cutter, extracting a portion of one feature class based on the boundaries of another polygon feature class.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Merge two datasets together', 0), (@q_id, 'b', 'Calculate the area of a polygon', 0), (@q_id, 'c', 'Create a buffer zone', 0), (@q_id, 'd', 'Extract data based on a boundary', 1);

-- Question 110
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'Which of the following is a key benefit of using a Geographic Information System (GIS)?', 'a', 'The core strength of GIS is its ability to integrate and analyze diverse datasets based on their common geographic location.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Decision support through spatial integration', 1), (@q_id, 'b', 'Replacing the need for field work', 0), (@q_id, 'c', 'Eliminating all data errors', 0), (@q_id, 'd', 'Reducing the need for computers', 0);

SET FOREIGN_KEY_CHECKS=1;
