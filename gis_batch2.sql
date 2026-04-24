-- GIS Exit Exam 2018 - Questions 11-30 (Batches 2 and 3)
SET FOREIGN_KEY_CHECKS=0;
SET @exam_id = (SELECT id FROM exams WHERE exam_title = 'GIS Exit Exam 2018' LIMIT 1);

-- Ensure required topics exist
INSERT INTO topics (topic_name, created_at, updated_at) VALUES 
('Spatial Analysis', NOW(), NOW()),
('Remote Sensing', NOW(), NOW())
ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);

-- Question 11
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'The set of rules that defines how geographic features share a common relative location is known as:', 'c', 'Topology establishes the geometric relationships (adjacency, containment, connectivity) between spatial features, independent of their coordinates.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Georeferencing', 0), (@q_id, 'b', 'Digitization', 0), (@q_id, 'c', 'Topology', 1), (@q_id, 'd', 'Spatial Join', 0);

-- Question 12
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'Information that describes the characteristics of geographic features, usually stored in a table, is called:', 'a', 'Attribute data provides the "what" for every "where" in a GIS, describing properties like name, population, or land use type.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Attribute data', 1), (@q_id, 'b', 'Spatial data', 0), (@q_id, 'c', 'Metadata', 0), (@q_id, 'd', 'Relational data', 0);

-- Question 13
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'Which spatial analysis operation involves creating a zone of a specified distance around a geographic feature?', 'b', 'Buffering creates a new polygon representing the area within a set proximity of a point, line, or area feature.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Clipping', 0), (@q_id, 'b', 'Buffering', 1), (@q_id, 'c', 'Dissolving', 0), (@q_id, 'd', 'Intersecting', 0);

-- Question 14
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'The degree to which data matches the real world is referred to as:', 'd', 'Accuracy is a measure of how close a map distance or coordinate is to its actual value on the Earth’s surface.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Precision', 0), (@q_id, 'b', 'Reliability', 0), (@q_id, 'c', 'Resolution', 0), (@q_id, 'd', 'Accuracy', 1);

-- Question 15
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'The process of combining two or more spatial data layers to create a new output layer is known as:', 'a', 'Overlay analysis (like Intersect or Union) integrates different data sets to find spatial coincidences or relationships.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Overlay analysis', 1), (@q_id, 'b', 'Proximity analysis', 0), (@q_id, 'c', 'Network analysis', 0), (@q_id, 'd', 'Statistical analysis', 0);

-- Question 16
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'In a GIS, "spaghetti data" refers to vector data that:', 'c', 'Spaghetti data lacks topological relationships, meaning lines may overlap or cross without being mathematically connected at intersections.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Contains smooth curves', 0), (@q_id, 'b', 'Has high precision', 0), (@q_id, 'c', 'Lacks topological structure', 1), (@q_id, 'd', 'Is only used for roads', 0);

-- Question 17
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'A unique identifier used to link spatial data with attribute data is called a:', 'b', 'A Primary Key (or Feature ID) ensures that each record in the attribute table is correctly associated with exactly one geographic feature.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Foreign key', 0), (@q_id, 'b', 'Primary key', 1), (@q_id, 'c', 'Composite key', 0), (@q_id, 'd', 'Index key', 0);

-- Question 18
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'What is the main purpose of "Spatial Interpolation"?', 'd', 'Interpolation is used to estimate unknown values for locations based on a set of known sample points (e.g., predicting rainfall between weather stations).', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'To measure distances', 0), (@q_id, 'b', 'To convert raster to vector', 0), (@q_id, 'c', 'To select features by location', 0), (@q_id, 'd', 'To predict values at unsampled locations', 1);

-- Question 19
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'Data about data, which provides information on the source, quality, and creation date of a dataset, is:', 'a', 'Metadata is essential for understanding the context and limitations of a geographic dataset before using it for analysis.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Metadata', 1), (@q_id, 'b', 'Attribute table', 0), (@q_id, 'c', 'Data dictionary', 0), (@q_id, 'd', 'Catalog file', 0);

-- Question 20
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'Which of the following is an example of a "Topological Error"?', 'c', 'Dangles (undershoots or overshoots) occur when lines that should connect fail to do so, breaking the network logic.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Low resolution', 0), (@q_id, 'b', 'Incorrect scale', 0), (@q_id, 'c', 'Dangling nodes', 1), (@q_id, 'd', 'Color distortion', 0);

-- Question 21
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'A common file format for storing vector data, developed by ESRI, is the:', 'b', 'The Shapefile (.shp) is an industry-standard format for storing the geometric location and attribute information of geographic features.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'GeoJSON', 0), (@q_id, 'b', 'Shapefile', 1), (@q_id, 'c', 'KML', 0), (@q_id, 'd', 'TIFF', 0);

-- Question 22
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'A relationship between two tables where one record in the first table corresponds to many records in the second table is:', 'a', 'A One-to-Many relationship is common in GIS, such as one "County" polygon linked to many "Demographic" records over different years.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'One-to-many', 1), (@q_id, 'b', 'One-to-one', 0), (@q_id, 'c', 'Many-to-many', 0), (@q_id, 'd', 'Many-to-one', 0);

-- Question 23
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'The process of capturing information about the Earth’s surface from a distance using sensors is:', 'c', 'Remote Sensing utilizes satellites or aircraft to collect data through electromagnetic radiation without making physical contact.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Photogrammetry', 0), (@q_id, 'b', 'Surveying', 0), (@q_id, 'c', 'Remote sensing', 1), (@q_id, 'd', 'Geostatistics', 0);

-- Question 24
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'Which type of remote sensing sensor provides its own source of energy (e.g., Radar or LiDAR)?', 'b', 'Active sensors emit radiation to "illuminate" the target and then measure the energy reflected back, allowing for night-time operation.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Passive sensor', 0), (@q_id, 'b', 'Active sensor', 1), (@q_id, 'c', 'Thermal sensor', 0), (@q_id, 'd', 'Optical sensor', 0);

-- Question 25
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'A system of satellites used to determine precise coordinates on the Earth’s surface is:', 'd', 'The Global Positioning System (GPS), part of GNSS, allows receivers to calculate 3D position (lat/long/alt) by timing signals from multiple satellites.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'GIS', 0), (@q_id, 'b', 'USGS', 0), (@q_id, 'c', 'INS', 0), (@q_id, 'd', 'GPS', 1);

-- Question 26
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'A map that uses different colors or shading to represent the average values of a variable in a specific area is a:', 'a', 'Choropleth maps are essential for visualizing statistical data (like population density) across predefined geographic areas like districts.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Choropleth map', 1), (@q_id, 'b', 'Isopleth map', 0), (@q_id, 'c', 'Dot density map', 0), (@q_id, 'd', 'Topographic map', 0);

-- Question 27
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Spatial Analysis' LIMIT 1), 'What is the primary function of "Reclassification" in spatial analysis?', 'c', 'Reclassification involves assigning new values to an existing dataset based on a specific rule, often to simplify data for further modeling.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'To smooth data', 0), (@q_id, 'b', 'To project coordinates', 0), (@q_id, 'c', 'To assign new values based on criteria', 1), (@q_id, 'd', 'To remove noise', 0);

-- Question 28
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Remote Sensing' LIMIT 1), 'The smallest area on the ground that can be distinguished as a separate unit in a remote sensing image is:', 'b', 'Spatial resolution is determined by the pixel size; the smaller the pixel, the higher the detail visible in the imagery.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Spectral resolution', 0), (@q_id, 'b', 'Spatial resolution', 1), (@q_id, 'c', 'Temporal resolution', 0), (@q_id, 'd', 'Radiometric resolution', 0);

-- Question 29
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'Which of the following is a key characteristic of the "Geodatabase" model?', 'd', 'Geodatabases (like those in ArcGIS) allow for the storage of both spatial and non-spatial data within a single relational database management system.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Only stores raster data', 0), (@q_id, 'b', 'Is a flat-file format', 0), (@q_id, 'c', 'Does not support topology', 0), (@q_id, 'd', 'Integrates spatial and attribute data in an RDBMS', 1);

-- Question 30
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'In cartography, the "Map Legend" is used to:', 'a', 'The legend provides a key to the symbols, colors, and line types used on the map, making the data readable for the user.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Explain map symbols', 1), (@q_id, 'b', 'Show map orientation', 0), (@q_id, 'c', 'Measure distances', 0), (@q_id, 'd', 'Display metadata', 0);

SET FOREIGN_KEY_CHECKS=1;
