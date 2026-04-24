-- GIS Exit Exam 2018 - Questions 41-50 (Batch 5)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'GIS Exit Exam 2018' LIMIT 1);

-- Question 41
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'A "Quadtree" is a spatial data structure used to store and index:', 'b', 'Quadtrees are a method of hierarchical space partitioning, commonly used to compress and index raster data by recursively dividing regions into four quadrants.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Vector data', 0), (@q_id, 'b', 'Raster data', 1), (@q_id, 'c', 'Metadata', 0), (@q_id, 'd', 'Topological rules', 0);

-- Question 42
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'Which of the following is a significant source of error in GPS measurements?', 'a', 'Atmospheric interference (ionospheric and tropospheric delay) slows down the satellite signal, leading to errors in distance calculation.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Atmospheric interference', 1), (@q_id, 'b', 'Map scale', 0), (@q_id, 'c', 'Database size', 0), (@q_id, 'd', 'Pixel resolution', 0);

-- Question 43
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'A map that distorts the size of geographic areas to reflect a specific variable (like population or GDP) is a:', 'c', 'A Cartogram intentionally replaces geographic area with a thematic variable to emphasize the scale of that variable rather than true land area.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Topographic map', 0), (@q_id, 'b', 'Choropleth map', 0), (@q_id, 'c', 'Cartogram', 1), (@q_id, 'd', 'Isoline map', 0);

-- Question 44
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'The process of grouping pixels in a remote sensing image into meaningful categories based on their spectral signatures is:', 'd', 'Image classification (Supervised or Unsupervised) converts raw spectral data into thematic maps, such as land cover types.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Georeferencing', 0), (@q_id, 'b', 'Filtering', 0), (@q_id, 'c', 'Interpolation', 0), (@q_id, 'd', 'Image classification', 1);

-- Question 45
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'Which of the following represents a "Continuous" geographic phenomenon?', 'b', 'Elevation is a continuous field; every point on Earth has a value, and values change gradually across space, unlike discrete features like buildings.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A city boundary', 0), (@q_id, 'b', 'Surface elevation', 1), (@q_id, 'c', 'A river network', 0), (@q_id, 'd', 'A parcel of land', 0);

-- Question 46
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'In GIS, a "Viewshed Analysis" is used to determine:', 'a', 'Viewshed analysis uses a digital elevation model (DEM) to calculate all areas that are visible from a specific observer point.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Visible areas from a point', 1), (@q_id, 'b', 'The shortest path between cities', 0), (@q_id, 'c', 'Population density', 0), (@q_id, 'd', 'Soil moisture content', 0);

-- Question 47
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'Which type of remote sensing classification requires the user to provide "training sites" or sample areas?', 'c', 'In Supervised Classification, the analyst "trains" the software to recognize specific spectral signatures by selecting known areas of interest.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Unsupervised classification', 0), (@q_id, 'b', 'Feature extraction', 0), (@q_id, 'c', 'Supervised classification', 1), (@q_id, 'd', 'Principal component analysis', 0);

-- Question 48
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'A "Relational Database Management System" (RDBMS) organizes data into:', 'b', 'An RDBMS stores data in tables consisting of rows (records) and columns (attributes), which can be linked via keys.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'A hierarchy of folders', 0), (@q_id, 'b', 'A set of related tables', 1), (@q_id, 'c', 'A single flat file', 0), (@q_id, 'd', 'Unstructured documents', 0);

-- Question 49
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'What is the primary purpose of "Generalization" in cartography?', 'd', 'Generalization simplifies map features (like smoothing a jagged coastline) to maintain clarity as the map scale decreases.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'To increase detail', 0), (@q_id, 'b', 'To change the map projection', 0), (@q_id, 'c', 'To add metadata', 0), (@q_id, 'd', 'To reduce complexity for smaller scales', 1);

-- Question 50
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'Which of the following is a primary data source for a GIS?', 'a', 'Field surveys (using GPS or traditional surveying) are primary sources, whereas scanned maps or published census data are secondary sources.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Direct field survey', 1), (@q_id, 'b', 'Scanning a paper map', 0), (@q_id, 'c', 'Downloading a public dataset', 0), (@q_id, 'd', 'Digitizing an old atlas', 0);

SET FOREIGN_KEY_CHECKS=1;
