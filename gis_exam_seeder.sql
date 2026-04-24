-- Seeder for GIS Exit Exam 2018
SET FOREIGN_KEY_CHECKS=0;

-- 1. Create the GIS Department (if it doesn't exist)
INSERT INTO departments (name, created_at, updated_at)
SELECT 'GIS (Geographic Information Systems)', NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM departments WHERE name = 'GIS (Geographic Information Systems)');

SET @dept_id = (SELECT id FROM departments WHERE name = 'GIS (Geographic Information Systems)' LIMIT 1);

-- 2. Clean up any existing record with this title
DELETE FROM questions WHERE exam_id IN (SELECT id FROM exams WHERE exam_title = 'GIS Exit Exam 2018');
DELETE FROM exams WHERE exam_title = 'GIS Exit Exam 2018';

-- 3. Create the Exam record (Category ID 5: Exit Exam)
INSERT INTO exams (exam_title, category_id, department_id, is_active, created_by, created_at, updated_at)
VALUES ('GIS Exit Exam 2018', 5, @dept_id, 1, 1, NOW(), NOW());
SET @exam_id = LAST_INSERT_ID();

-- 4. Insert Topics
INSERT INTO topics (topic_name, created_at, updated_at) VALUES
('GIS Core Concepts', NOW(), NOW()),
('Data Models', NOW(), NOW()),
('Coordinate Systems & Projections', NOW(), NOW()),
('GIS Databases', NOW(), NOW()),
('Cartography', NOW(), NOW())
ON DUPLICATE KEY UPDATE topic_name=VALUES(topic_name);

-- =============================================
-- Questions 1-10
-- =============================================

-- Question 1
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'Which of the following is NOT a core component of a Geographic Information System?', 'd', 'While social media can provide data, the five core components of GIS are Hardware, Software, Data, People, and Methods.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Hardware', 0), (@q_id, 'b', 'Software', 0), (@q_id, 'c', 'Data', 0), (@q_id, 'd', 'Social Media', 1);

-- Question 2
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'A data model that represents geographic features as a series of discrete points, lines, and polygons is known as:', 'a', 'The vector data model uses coordinates to define explicit boundaries and shapes, making it ideal for discrete features like roads or property lines.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Vector data model', 1), (@q_id, 'b', 'Raster data model', 0), (@q_id, 'c', 'Object-oriented model', 0), (@q_id, 'd', 'Network model', 0);

-- Question 3
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'In a raster data model, the smallest unit of information is a:', 'b', 'A pixel (or cell) represents a specific area on the ground and holds a single value representing a characteristic of that location.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Vertex', 0), (@q_id, 'b', 'Pixel (Cell)', 1), (@q_id, 'c', 'Node', 0), (@q_id, 'd', 'Polygon', 0);

-- Question 4
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'Which coordinate system uses latitude and longitude to specify locations on the Earth’s surface?', 'c', 'The Geographic Coordinate System (GCS) uses a three-dimensional spherical surface to define locations in degrees, minutes, and seconds.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Projected Coordinate System', 0), (@q_id, 'b', 'Universal Transverse Mercator', 0), (@q_id, 'c', 'Geographic Coordinate System', 1), (@q_id, 'd', 'State Plane Coordinate System', 0);

-- Question 5
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'The process of transforming the 3D curved surface of the Earth onto a 2D flat map is called:', 'a', 'Map projection is the mathematical transformation required to flatten the globe, which inevitably introduces some level of distortion.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Map projection', 1), (@q_id, 'b', 'Georeferencing', 0), (@q_id, 'c', 'Digitization', 0), (@q_id, 'd', 'Interpolation', 0);

-- Question 6
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Core Concepts' LIMIT 1), 'What does the acronym "GIS" stand for?', 'b', 'Geographic Information System is the correct term for the framework used to gather, manage, and analyze spatial and geographic data.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Geological Information System', 0), (@q_id, 'b', 'Geographic Information System', 1), (@q_id, 'c', 'Global Information System', 0), (@q_id, 'd', 'Graphical Information System', 0);

-- Question 7
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='GIS Databases' LIMIT 1), 'A systematic collection of data that is organized so that it can be easily accessed, managed, and updated is a:', 'd', 'A database is the underlying structure that stores the attribute information linked to geographic features in a GIS.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Spreadsheet', 0), (@q_id, 'b', 'Metadata file', 0), (@q_id, 'c', 'File folder', 0), (@q_id, 'd', 'Database', 1);

-- Question 8
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Data Models' LIMIT 1), 'Which of the following is an advantage of the vector data model over the raster data model?', 'a', 'Vector models provide higher geographic accuracy for discrete features and are more efficient for storing topological relationships.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'High geographic accuracy for discrete features', 1), (@q_id, 'b', 'Simpler data structure', 0), (@q_id, 'c', 'Better for continuous data like temperature', 0), (@q_id, 'd', 'Faster processing for overlay analysis', 0);

-- Question 9
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Coordinate Systems & Projections' LIMIT 1), 'A reference surface used to define the shape and size of the Earth for mapping purposes is a:', 'c', 'A datum (such as WGS84) provides the frame of reference for measuring locations on the Earth’s surface.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Spheroid', 0), (@q_id, 'b', 'Geoid', 0), (@q_id, 'c', 'Datum', 1), (@q_id, 'd', 'Ellipsoid', 0);

-- Question 10
INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Cartography' LIMIT 1), 'The relationship between the distance on a map and the actual distance on the ground is known as:', 'b', 'Map scale is typically expressed as a ratio (e.g., 1:50,000) to indicate the level of reduction from reality.', 'multiple_choice', 1, 1, 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES
(@q_id, 'a', 'Legend', 0), (@q_id, 'b', 'Map scale', 1), (@q_id, 'c', 'Compass rose', 0), (@q_id, 'd', 'Coordinate grid', 0);

SET FOREIGN_KEY_CHECKS=1;
