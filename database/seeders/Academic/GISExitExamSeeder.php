<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class GISExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10003;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'GIS Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 31,
            'total_time' => 120, 'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'Which of the following is NOT a core component of a Geographic Information System?', 'answer' => 'Social Media', 'explanation' => 'While social media can provide data, the five core components of GIS are Hardware, Software, Data, People, and Methods.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hardware', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Software', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Data', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Social Media', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A data model that represents geographic features as a series of discrete points, lines, and polygons is known as:', 'answer' => 'Vector data model', 'explanation' => 'The vector data model uses coordinates to define explicit boundaries and shapes, making it ideal for discrete features like roads or property lines.',
                'options' => [
                    ['label' => 'a', 'text' => 'Vector data model', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Raster data model', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Object-oriented model', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Network model', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a raster data model, the smallest unit of information is a:', 'answer' => 'Pixel (Cell)', 'explanation' => 'A pixel (or cell) represents a specific area on the ground and holds a single value representing a characteristic of that location.',
                'options' => [
                    ['label' => 'a', 'text' => 'Vertex', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pixel (Cell)', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Node', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Polygon', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which coordinate system uses latitude and longitude to specify locations on the Earth’s surface?', 'answer' => 'Geographic Coordinate System', 'explanation' => 'The Geographic Coordinate System (GCS) uses a three-dimensional spherical surface to define locations in degrees, minutes, and seconds.',
                'options' => [
                    ['label' => 'a', 'text' => 'Projected Coordinate System', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Universal Transverse Mercator', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Geographic Coordinate System', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'State Plane Coordinate System', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of transforming the 3D curved surface of the Earth onto a 2D flat map is called:', 'answer' => 'Map projection', 'explanation' => 'Map projection is the mathematical transformation required to flatten the globe, which inevitably introduces some level of distortion.',
                'options' => [
                    ['label' => 'a', 'text' => 'Map projection', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Georeferencing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Digitization', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Interpolation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What does the acronym "GIS" stand for?', 'answer' => 'Geographic Information System', 'explanation' => 'Geographic Information System is the correct term for the framework used to gather, manage, and analyze spatial and geographic data.',
                'options' => [
                    ['label' => 'a', 'text' => 'Geological Information System', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Geographic Information System', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Global Information System', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Graphical Information System', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A systematic collection of data that is organized so that it can be easily accessed, managed, and updated is a:', 'answer' => 'Database', 'explanation' => 'A database is the underlying structure that stores the attribute information linked to geographic features in a GIS.',
                'options' => [
                    ['label' => 'a', 'text' => 'Spreadsheet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Metadata file', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'File folder', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Database', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is an advantage of the vector data model over the raster data model?', 'answer' => 'High geographic accuracy for discrete features', 'explanation' => 'Vector models provide higher geographic accuracy for discrete features and are more efficient for storing topological relationships.',
                'options' => [
                    ['label' => 'a', 'text' => 'High geographic accuracy for discrete features', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Simpler data structure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Better for continuous data like temperature', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Faster processing for overlay analysis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A reference surface used to define the shape and size of the Earth for mapping purposes is a:', 'answer' => 'Datum', 'explanation' => 'A datum (such as WGS84) provides the frame of reference for measuring locations on the Earth’s surface.',
                'options' => [
                    ['label' => 'a', 'text' => 'Spheroid', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Geoid', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Datum', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Ellipsoid', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The relationship between the distance on a map and the actual distance on the ground is known as:', 'answer' => 'Map scale', 'explanation' => 'Map scale is typically expressed as a ratio (e.g., 1:50,000) to indicate the level of reduction from reality.',
                'options' => [
                    ['label' => 'a', 'text' => 'Legend', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Map scale', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Compass rose', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Coordinate grid', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The set of rules that defines how geographic features share a common relative location is known as:', 'answer' => 'Topology', 'explanation' => 'Topology establishes the geometric relationships (adjacency, containment, connectivity) between spatial features, independent of their coordinates.',
                'options' => [
                    ['label' => 'a', 'text' => 'Georeferencing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Digitization', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Topology', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Spatial Join', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Information that describes the characteristics of geographic features, usually stored in a table, is called:', 'answer' => 'Attribute data', 'explanation' => 'Attribute data provides the "what" for every "where" in a GIS, describing properties like name, population, or land use type.',
                'options' => [
                    ['label' => 'a', 'text' => 'Attribute data', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Spatial data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Metadata', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Relational data', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which spatial analysis operation involves creating a zone of a specified distance around a geographic feature?', 'answer' => 'Buffering', 'explanation' => 'Buffering creates a new polygon representing the area within a set proximity of a point, line, or area feature.',
                'options' => [
                    ['label' => 'a', 'text' => 'Clipping', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Buffering', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Dissolving', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Intersecting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The degree to which data matches the real world is referred to as:', 'answer' => 'Accuracy', 'explanation' => 'Accuracy is a measure of how close a map distance or coordinate is to its actual value on the Earth’s surface.',
                'options' => [
                    ['label' => 'a', 'text' => 'Precision', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Reliability', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Resolution', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Accuracy', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The process of combining two or more spatial data layers to create a new output layer is known as:', 'answer' => 'Overlay analysis', 'explanation' => 'Overlay analysis (like Intersect or Union) integrates different data sets to find spatial coincidences or relationships.',
                'options' => [
                    ['label' => 'a', 'text' => 'Overlay analysis', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Proximity analysis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Network analysis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Statistical analysis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a GIS, "spaghetti data" refers to vector data that:', 'answer' => 'Lacks topological structure', 'explanation' => 'Spaghetti data lacks topological relationships, meaning lines may overlap or cross without being mathematically connected at intersections.',
                'options' => [
                    ['label' => 'a', 'text' => 'Contains smooth curves', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Has high precision', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Lacks topological structure', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Is only used for roads', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A unique identifier used to link spatial data with attribute data is called a:', 'answer' => 'Primary key', 'explanation' => 'A Primary Key (or Feature ID) ensures that each record in the attribute table is correctly associated with exactly one geographic feature.',
                'options' => [
                    ['label' => 'a', 'text' => 'Foreign key', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Primary key', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Composite key', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Index key', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the main purpose of "Spatial Interpolation"?', 'answer' => 'To predict values at unsampled locations', 'explanation' => 'Interpolation is used to estimate unknown values for locations based on a set of known sample points (e.g., predicting rainfall between weather stations).',
                'options' => [
                    ['label' => 'a', 'text' => 'To measure distances', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To convert raster to vector', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To select features by location', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To predict values at unsampled locations', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Data about data, which provides information on the source, quality, and creation date of a dataset, is:', 'answer' => 'Metadata', 'explanation' => 'Metadata is essential for understanding the context and limitations of a geographic dataset before using it for analysis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Metadata', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Attribute table', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Data dictionary', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Catalog file', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an example of a "Topological Error"?', 'answer' => 'Dangling nodes', 'explanation' => 'Dangles (undershoots or overshoots) occur when lines that should connect fail to do so, breaking the network logic.',
                'options' => [
                    ['label' => 'a', 'text' => 'Low resolution', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Incorrect scale', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Dangling nodes', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Color distortion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A common file format for storing vector data, developed by ESRI, is the:', 'answer' => 'Shapefile', 'explanation' => 'The Shapefile (.shp) is an industry-standard format for storing the geometric location and attribute information of geographic features.',
                'options' => [
                    ['label' => 'a', 'text' => 'GeoJSON', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Shapefile', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'KML', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'TIFF', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A relationship between two tables where one record in the first table corresponds to many records in the second table is:', 'answer' => 'One-to-many', 'explanation' => 'A One-to-Many relationship is common in GIS, such as one "County" polygon linked to many "Demographic" records over different years.',
                'options' => [
                    ['label' => 'a', 'text' => 'One-to-many', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'One-to-one', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Many-to-many', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Many-to-one', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of capturing information about the Earth’s surface from a distance using sensors is:', 'answer' => 'Remote sensing', 'explanation' => 'Remote Sensing utilizes satellites or aircraft to collect data through electromagnetic radiation without making physical contact.',
                'options' => [
                    ['label' => 'a', 'text' => 'Photogrammetry', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Surveying', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Remote sensing', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Geostatistics', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of remote sensing sensor provides its own source of energy (e.g., Radar or LiDAR)?', 'answer' => 'Active sensor', 'explanation' => 'Active sensors emit radiation to "illuminate" the target and then measure the energy reflected back, allowing for night-time operation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Passive sensor', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Active sensor', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Thermal sensor', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Optical sensor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A system of satellites used to determine precise coordinates on the Earth’s surface is:', 'answer' => 'GPS', 'explanation' => 'The Global Positioning System (GPS), part of GNSS, allows receivers to calculate 3D position (lat/long/alt) by timing signals from multiple satellites.',
                'options' => [
                    ['label' => 'a', 'text' => 'GIS', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'USGS', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'INS', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'GPS', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A map that uses different colors or shading to represent the average values of a variable in a specific area is a:', 'answer' => 'Choropleth map', 'explanation' => 'Choropleth maps are essential for visualizing statistical data (like population density) across predefined geographic areas like districts.',
                'options' => [
                    ['label' => 'a', 'text' => 'Choropleth map', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Isopleth map', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Dot density map', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Topographic map', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary function of "Reclassification" in spatial analysis?', 'answer' => 'To assign new values based on criteria', 'explanation' => 'Reclassification involves assigning new values to an existing dataset based on a specific rule, often to simplify data for further modeling.',
                'options' => [
                    ['label' => 'a', 'text' => 'To smooth data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To project coordinates', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To assign new values based on criteria', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'To remove noise', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The smallest area on the ground that can be distinguished as a separate unit in a remote sensing image is:', 'answer' => 'Spatial resolution', 'explanation' => 'Spatial resolution is determined by the pixel size; the smaller the pixel, the higher the detail visible in the imagery.',
                'options' => [
                    ['label' => 'a', 'text' => 'Spectral resolution', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Spatial resolution', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Temporal resolution', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Radiometric resolution', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a key characteristic of the "Geodatabase" model?', 'answer' => 'Integrates spatial and attribute data in an RDBMS', 'explanation' => 'Geodatabases (like those in ArcGIS) allow for the storage of both spatial and non-spatial data within a single relational database management system.',
                'options' => [
                    ['label' => 'a', 'text' => 'Only stores raster data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Is a flat-file format', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Does not support topology', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Integrates spatial and attribute data in an RDBMS', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In cartography, the "Map Legend" is used to:', 'answer' => 'Explain map symbols', 'explanation' => 'The legend provides a key to the symbols, colors, and line types used on the map, making the data readable for the user.',
                'options' => [
                    ['label' => 'a', 'text' => 'Explain map symbols', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Show map orientation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Measure distances', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Display metadata', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a widely used open-source Desktop GIS software?', 'answer' => 'QGIS', 'explanation' => 'QGIS (Quantum GIS) is the leading free and open-source desktop GIS application, supporting numerous vector, raster, and database formats.',
                'options' => [
                    ['label' => 'a', 'text' => 'ArcGIS Pro', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'QGIS', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'MapInfo', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Global Mapper', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of assigning geographic coordinates to an image or a dataset that lacks spatial reference is:', 'answer' => 'Georeferencing', 'explanation' => 'Georeferencing involves aligning unreferenced data (like a scanned paper map) to a known coordinate system using control points.',
                'options' => [
                    ['label' => 'a', 'text' => 'Georeferencing', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Projection', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Digitization', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Buffer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A spatial analysis technique used to identify clusters of high or low values in a dataset is:', 'answer' => 'Hot Spot Analysis', 'explanation' => 'Hot Spot Analysis (Getis-Ord Gi*) calculates statistically significant spatial clusters of high values (hot spots) and low values (cold spots).',
                'options' => [
                    ['label' => 'a', 'text' => 'Overlay Analysis', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Buffering', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hot Spot Analysis', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Interpolation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which part of the electromagnetic spectrum is commonly used in remote sensing to monitor vegetation health?', 'answer' => 'Near-Infrared (NIR)', 'explanation' => 'Near-Infrared (NIR) is strongly reflected by healthy chlorophyll, making it the primary band for calculating indices like NDVI.',
                'options' => [
                    ['label' => 'a', 'text' => 'X-rays', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ultraviolet', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Radio waves', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Near-Infrared (NIR)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Completeness" in GIS data quality refers to:', 'answer' => 'Presence of all required data', 'explanation' => 'Completeness measures whether all required features and attributes for a specific area and time are present in the dataset.',
                'options' => [
                    ['label' => 'a', 'text' => 'Geometric accuracy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Presence of all required data', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Consistency of values', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Currentness of data', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a common map projection that preserves directions and shapes of small areas, but distorts size?', 'answer' => 'Mercator', 'explanation' => 'The Mercator projection is a conformal projection widely used for navigation because it represents lines of constant course as straight segments.',
                'options' => [
                    ['label' => 'a', 'text' => 'Mercator', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Peters', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Robinson', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Mollweide', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "TIN" (Triangulated Irregular Network) is a vector-based representation of:', 'answer' => 'Surface elevation', 'explanation' => 'TINs represent surface morphology (elevation) using a network of non-overlapping triangles, allowing for varying levels of detail based on terrain complexity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Land use classes', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Population density', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Surface elevation', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'River networks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In remote sensing, "Temporal Resolution" refers to:', 'answer' => 'Frequency of data collection', 'explanation' => 'Temporal resolution is the revisit time—the frequency with which a sensor captures imagery of the exact same location on Earth.',
                'options' => [
                    ['label' => 'a', 'text' => 'Pixel size', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Number of spectral bands', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Radiometric range', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Frequency of data collection', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The process of cleaning and organizing data to ensure it follows a specific structure and rules is:', 'answer' => 'Data standardization', 'explanation' => 'Data normalization or standardization reduces redundancy and improves data integrity within a GIS database.',
                'options' => [
                    ['label' => 'a', 'text' => 'Data entry', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Data standardization', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Data visualization', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Data archiving', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which analysis tool would you use to determine the shortest path between two points in a road network?', 'answer' => 'Network Analysis', 'explanation' => 'Network Analysis uses connectivity and impedance (like distance or travel time) to solve routing and allocation problems.',
                'options' => [
                    ['label' => 'a', 'text' => 'Network Analysis', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Proximity Analysis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Point Pattern Analysis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Viewshed Analysis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Quadtree" is a spatial data structure used to store and index:', 'answer' => 'Raster data', 'explanation' => 'Quadtrees are a method of hierarchical space partitioning, commonly used to compress and index raster data by recursively dividing regions into four quadrants.',
                'options' => [
                    ['label' => 'a', 'text' => 'Vector data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Raster data', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Metadata', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Topological rules', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a significant source of error in GPS measurements?', 'answer' => 'Atmospheric interference', 'explanation' => 'Atmospheric interference (ionospheric and tropospheric delay) slows down the satellite signal, leading to errors in distance calculation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Atmospheric interference', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Map scale', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Database size', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Pixel resolution', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A map that distorts the size of geographic areas to reflect a specific variable (like population or GDP) is a:', 'answer' => 'Cartogram', 'explanation' => 'A Cartogram intentionally replaces geographic area with a thematic variable to emphasize the scale of that variable rather than true land area.',
                'options' => [
                    ['label' => 'a', 'text' => 'Topographic map', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Choropleth map', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cartogram', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Isoline map', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of grouping pixels in a remote sensing image into meaningful categories based on their spectral signatures is:', 'answer' => 'Image classification', 'explanation' => 'Image classification (Supervised or Unsupervised) converts raw spectral data into thematic maps, such as land cover types.',
                'options' => [
                    ['label' => 'a', 'text' => 'Georeferencing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Filtering', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Interpolation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Image classification', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following represents a "Continuous" geographic phenomenon?', 'answer' => 'Surface elevation', 'explanation' => 'Elevation is a continuous field; every point on Earth has a value, and values change gradually across space, unlike discrete features like buildings.',
                'options' => [
                    ['label' => 'a', 'text' => 'A city boundary', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Surface elevation', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'A river network', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A parcel of land', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In GIS, a "Viewshed Analysis" is used to determine:', 'answer' => 'Visible areas from a point', 'explanation' => 'Viewshed analysis uses a digital elevation model (DEM) to calculate all areas that are visible from a specific observer point.',
                'options' => [
                    ['label' => 'a', 'text' => 'Visible areas from a point', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The shortest path between cities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Population density', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Soil moisture content', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of remote sensing classification requires the user to provide "training sites" or sample areas?', 'answer' => 'Supervised classification', 'explanation' => 'In Supervised Classification, the analyst "trains" the software to recognize specific spectral signatures by selecting known areas of interest.',
                'options' => [
                    ['label' => 'a', 'text' => 'Unsupervised classification', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Feature extraction', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Supervised classification', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Principal component analysis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Relational Database Management System" (RDBMS) organizes data into:', 'answer' => 'A set of related tables', 'explanation' => 'An RDBMS stores data in tables consisting of rows (records) and columns (attributes), which can be linked via keys.',
                'options' => [
                    ['label' => 'a', 'text' => 'A hierarchy of folders', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A set of related tables', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'A single flat file', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Unstructured documents', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary purpose of "Generalization" in cartography?', 'answer' => 'To reduce complexity for smaller scales', 'explanation' => 'Generalization simplifies map features (like smoothing a jagged coastline) to maintain clarity as the map scale decreases.',
                'options' => [
                    ['label' => 'a', 'text' => 'To increase detail', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To change the map projection', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To add metadata', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To reduce complexity for smaller scales', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is a primary data source for a GIS?', 'answer' => 'Direct field survey', 'explanation' => 'Field surveys (using GPS or traditional surveying) are primary sources, whereas scanned maps or published census data are secondary sources.',
                'options' => [
                    ['label' => 'a', 'text' => 'Direct field survey', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Scanning a paper map', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Downloading a public dataset', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Digitizing an old atlas', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A data structure that represents a surface as a set of contiguous, non-overlapping triangles is a:', 'answer' => 'TIN', 'explanation' => 'A Triangulated Irregular Network (TIN) uses triangular facets to model terrain, efficiently handling areas with varying levels of topographic detail.',
                'options' => [
                    ['label' => 'a', 'text' => 'Grid', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Raster', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'TIN', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Lattice', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following describes "Spectral Resolution" in remote sensing?', 'answer' => 'The number and width of spectral bands', 'explanation' => 'Spectral resolution refers to the ability of a sensor to define fine wavelength intervals; the more bands a sensor has, the higher its spectral resolution.',
                'options' => [
                    ['label' => 'a', 'text' => 'The number and width of spectral bands', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The size of the smallest pixel', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The frequency of data capture', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The bit-depth of the data', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The use of different symbol sizes to represent the magnitude of a variable at specific points is called:', 'answer' => 'Proportional symbol mapping', 'explanation' => 'Proportional (or graduated) symbols change in size based on the attribute value, such as larger circles representing cities with higher populations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Choropleth mapping', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Proportional symbol mapping', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Isopleth mapping', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Dot mapping', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Projected Coordinate System" is always based on a:', 'answer' => 'Geographic Coordinate System', 'explanation' => 'Every projected system (2D) must be derived from a Geographic Coordinate System (3D), which provides the underlying spherical coordinates and datum.',
                'options' => [
                    ['label' => 'a', 'text' => 'Map scale', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Topographic map', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Digital Elevation Model', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Geographic Coordinate System', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the primary goal of "Suitability Analysis" in GIS?', 'answer' => 'To identify the best location for a task', 'explanation' => 'Suitability analysis (or land-use suitability) involves weighing and overlaying multiple criteria to find the best location for a specific purpose.',
                'options' => [
                    ['label' => 'a', 'text' => 'To identify the best location for a task', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To calculate the volume of a stockpile', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To correct image distortion', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To create a 3D fly-through', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The "NDVI" (Normalized Difference Vegetation Index) is calculated using which two spectral bands?', 'answer' => 'Red and Near-Infrared', 'explanation' => 'NDVI uses the Red and Near-Infrared (NIR) bands to quantify vegetation greenness based on how plants reflect and absorb these wavelengths.',
                'options' => [
                    ['label' => 'a', 'text' => 'Blue and Green', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Red and Blue', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Red and Near-Infrared', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Green and Shortwave Infrared', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Join" operation in a GIS database links two tables based on a:', 'answer' => 'Common attribute field', 'explanation' => 'Joins require a common attribute field (key) present in both tables to append the data from one table to another.',
                'options' => [
                    ['label' => 'a', 'text' => 'Coordinate pair', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Common attribute field', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Spatial buffer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Metadata tag', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a "Secondary" data collection method?', 'answer' => 'Digitizing existing paper maps', 'explanation' => 'Secondary data collection involves using existing sources like digitized historical maps, whereas GPS surveys or direct sensors are primary sources.',
                'options' => [
                    ['label' => 'a', 'text' => 'GPS field measurement', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Satellite imagery', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Airborne LiDAR', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Digitizing existing paper maps', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In map design, "Visual Hierarchy" refers to:', 'answer' => 'The order in which map elements are perceived', 'explanation' => 'Visual hierarchy is the arrangement of map elements to guide the viewer’s attention toward the most important information first.',
                'options' => [
                    ['label' => 'a', 'text' => 'The order in which map elements are perceived', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The precision of coordinates', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The file size of the map', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The number of layers used', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which data model is generally more efficient for performing complex pathfinding and network analysis?', 'answer' => 'Vector data model', 'explanation' => 'The vector data model is superior for networks because it explicitly stores topology and connectivity between points and lines.',
                'options' => [
                    ['label' => 'a', 'text' => 'Raster data model', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Vector data model', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Object-oriented model', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hierarchical model', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a common vector file format used for web-based mapping and data exchange?', 'answer' => 'GeoJSON', 'explanation' => 'GeoJSON is a lightweight, text-based format for encoding geographic data structures, widely used in web applications.',
                'options' => [
                    ['label' => 'a', 'text' => 'DWG', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'TIFF', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'GeoJSON', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'BMP', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A statistical measure used to determine the degree of spatial autocorrelation in a dataset is:', 'answer' => 'Moran’s I', 'explanation' => 'Moran’s I is a classic spatial statistic used to measure how much a feature is similar to its neighbors across a space.',
                'options' => [
                    ['label' => 'a', 'text' => 'Moran’s I', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'P-value', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Z-score', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'R-squared', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A satellite that orbits the Earth at the same rate the Earth rotates, appearing stationary over a fixed point, is in:', 'answer' => 'Geostationary orbit', 'explanation' => 'Geostationary orbits are essential for weather monitoring and communications because they provide continuous coverage of a specific region.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sun-synchronous orbit', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Geostationary orbit', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Polar orbit', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Elliptical orbit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The "Dissolve" tool in GIS is used to:', 'answer' => 'Combine adjacent features with the same attribute', 'explanation' => 'Dissolving aggregates features based on a specific attribute, removing the boundaries between adjacent polygons that share the same value.',
                'options' => [
                    ['label' => 'a', 'text' => 'Split a single feature into many', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Change the coordinate system', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Increase the number of vertices', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Combine adjacent features with the same attribute', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The UTM (Universal Transverse Mercator) system divides the Earth into how many longitudinal zones?', 'answer' => '60', 'explanation' => 'The UTM system uses 60 zones, each 6 degrees of longitude wide, to provide a high-accuracy projected coordinate system globally.',
                'options' => [
                    ['label' => 'a', 'text' => '24', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '36', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '60', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '180', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a primary disadvantage of the "Raster" data model?', 'answer' => 'Large file sizes and data redundancy', 'explanation' => 'Raster files can become extremely large as resolution increases, and they often suffer from "stair-stepping" aliasing at edges.',
                'options' => [
                    ['label' => 'a', 'text' => 'Large file sizes and data redundancy', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Inability to store continuous data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Complex topological structure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Difficult to display on screens', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of removing atmospheric effects (like haze) from satellite imagery is called:', 'answer' => 'Atmospheric correction', 'explanation' => 'Atmospheric correction ensures that the spectral values in an image represent the actual reflectance of the Earth’s surface.',
                'options' => [
                    ['label' => 'a', 'text' => 'Geometric correction', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Atmospheric correction', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Radiometric calibration', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Image enhancement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a GIS database, "Cardinality" refers to:', 'answer' => 'The numerical relationship between records', 'explanation' => 'Cardinality describes the numeric relationship between records in joined or related tables (e.g., 1:1, 1:N, M:N).',
                'options' => [
                    ['label' => 'a', 'text' => 'The direction of a line', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The number of colors in a map', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The numerical relationship between records', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The size of a database file', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the standard North arrow orientation for most conventional maps?', 'answer' => 'Top of the map', 'explanation' => 'By convention, maps are oriented so that North is at the top of the page unless otherwise specified.',
                'options' => [
                    ['label' => 'a', 'text' => 'Top of the map', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Bottom of the map', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Left of the map', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Right of the map', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Spatial Join" differs from an attribute join because it links tables based on:', 'answer' => 'Relative geographic location', 'explanation' => 'Spatial joins use location and geometric overlap (e.g., "contains" or "within") rather than a common text or numeric ID.',
                'options' => [
                    ['label' => 'a', 'text' => 'Primary keys', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Alphabetical order', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Creation date', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Relative geographic location', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which map scale is considered a "Large Scale" map?', 'answer' => '1:5,000', 'explanation' => 'A large-scale map (e.g., 1:5,000) shows a small area with high detail, whereas a small-scale map (e.g., 1:250,000) shows a large area with less detail.',
                'options' => [
                    ['label' => 'a', 'text' => '1:5,000', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '1:50,000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '1:500,000', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '1:5,000,000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The "FGDC" (Federal Geographic Data Committee) is primarily known for developing standards for:', 'answer' => 'Geospatial metadata', 'explanation' => 'The FGDC is responsible for the Content Standard for Digital Geospatial Metadata (CSDGM), ensuring data documentation is consistent.',
                'options' => [
                    ['label' => 'a', 'text' => 'Coordinate systems', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Geospatial metadata', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Satellite orbits', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hardware components', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What does the acronym "LiDAR" stand for?', 'answer' => 'Light Detection and Ranging', 'explanation' => 'Light Detection and Ranging (LiDAR) is an active remote sensing technology that uses laser pulses to measure distances and create high-resolution 3D models.',
                'options' => [
                    ['label' => 'a', 'text' => 'Light Imaging and Data Recording', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Laser Infrared Detection and Ranging', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Light Detection and Ranging', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Linear Detection and Reflectance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In spatial analysis, "Interpolation" is used to:', 'answer' => 'Predict unknown values from known points', 'explanation' => 'Interpolation predicts values for cells in a raster from a limited number of sample data points, commonly used for elevation or rainfall surfaces.',
                'options' => [
                    ['label' => 'a', 'text' => 'Reclassify data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Buffer a point', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Calculate slope', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Predict unknown values from known points', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which topological rule ensures that there are no gaps or overlaps between adjacent polygons?', 'answer' => 'Adjacency', 'explanation' => 'The "Must Not Have Gaps" and "Must Not Overlap" rules are critical for maintaining the integrity of parcel or administrative boundary data.',
                'options' => [
                    ['label' => 'a', 'text' => 'Connectivity', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Adjacency', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Containment', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Proximity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Hyperspectral" sensor is characterized by:', 'answer' => 'Hundreds of narrow spectral bands', 'explanation' => 'Hyperspectral sensors collect data in hundreds of very narrow, contiguous spectral bands, allowing for the identification of specific materials.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hundreds of narrow spectral bands', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Only three bands (RGB)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'High temporal resolution only', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Low spatial resolution', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The height of a point measured relative to a mathematical model of the Earth (the ellipsoid) is the:', 'answer' => 'Ellipsoidal height', 'explanation' => 'Ellipsoidal height is measured along the normal to the ellipsoid, whereas orthometric height is measured relative to the geoid (sea level).',
                'options' => [
                    ['label' => 'a', 'text' => 'Orthometric height', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Geoid height', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ellipsoidal height', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Topographic height', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Small-scale" map would be most appropriate for showing:', 'answer' => 'The entire world', 'explanation' => 'Small-scale maps cover vast areas like entire continents or the whole world, offering a generalized view of geography.',
                'options' => [
                    ['label' => 'a', 'text' => 'A city park', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A residential neighborhood', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A university campus', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The entire world', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A "Database Index" is used primarily to:', 'answer' => 'Speed up data queries', 'explanation' => 'Indices are data structures that improve the speed of data retrieval operations on a database table at the cost of additional storage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Secure the data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Speed up data queries', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Compress the file size', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Generate metadata', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a "Local" operation in raster analysis?', 'answer' => 'Cell-by-cell mathematical calculation', 'explanation' => 'Local operations compute a daily output value for each cell as a function of the value(s) for that same cell location in the input layers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cell-by-cell mathematical calculation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Calculation within a neighborhood window', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Calculation based on an entire zone', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Calculation for the whole raster extent', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ethical responsibility of a GIS professional regarding data privacy includes:', 'answer' => 'Protecting sensitive location information', 'explanation' => 'GIS professionals must ensure that spatial data does not violate individual privacy, especially when dealing with sensitive information like health records or exact home locations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sharing all data publicly', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Protecting sensitive location information', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ignoring data source errors', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Deleting all metadata', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In GIS, "Precision" refers to:', 'answer' => 'Consistency and level of detail in measurements', 'explanation' => 'Precision is the level of detail or the number of decimal places used in a measurement, whereas accuracy is how close that measurement is to the true value.',
                'options' => [
                    ['label' => 'a', 'text' => 'Closeness to the true value', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The age of the data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Consistency and level of detail in measurements', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The size of the map', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Digital Surface Model" (DSM) differs from a "Digital Elevation Model" (DEM) because it includes:', 'answer' => 'Buildings and vegetation', 'explanation' => 'A DSM captures the natural and built features on the Earths surface (like trees and buildings), while a DEM represents the bare ground (topography) only.',
                'options' => [
                    ['label' => 'a', 'text' => 'Buildings and vegetation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Only the bare Earth terrain', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Political boundaries', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ocean currents', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which satellite sensor is specifically designed for high-resolution commercial Earth observation?', 'answer' => 'WorldView-3', 'explanation' => 'WorldView-3 is a high-resolution commercial satellite capable of capturing imagery with a spatial resolution of 0.31 meters.',
                'options' => [
                    ['label' => 'a', 'text' => 'MODIS', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Landsat 8', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sentinel-2', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'WorldView-3', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the result of a "Boolean AND" operation in a raster overlay analysis?', 'answer' => 'Areas where all criteria are true', 'explanation' => 'A Boolean AND operation (Intersection) returns a value of 1 only where all input criteria are met simultaneously.',
                'options' => [
                    ['label' => 'a', 'text' => 'The average of all input values', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Areas where all criteria are true', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Areas where at least one criterion is true', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The sum of all input values', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The "Geoid" is a model of the Earth based on:', 'answer' => 'Earth’s gravity and mean sea level', 'explanation' => 'The Geoid is a model of global mean sea level that is used to measure precise surface elevations, influenced by the Earths gravity.',
                'options' => [
                    ['label' => 'a', 'text' => 'A perfect sphere', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A simple ellipsoid', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Earth’s gravity and mean sea level', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Topographic peaks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which map scale is considered "Large Scale"?', 'answer' => '1:5,000', 'explanation' => 'Large-scale maps (e.g., 1:1,000) show a small area with a high level of detail, whereas small-scale maps (1:1,000,000) show large areas with less detail.',
                'options' => [
                    ['label' => 'a', 'text' => '1:5,000', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '1:250,000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '1:1,000,000', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '1:5,000,000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Primary Key" in a database table must be:', 'answer' => 'Unique and non-null', 'explanation' => 'A primary key must contain unique values for every row and cannot contain null values, ensuring each record can be uniquely identified.',
                'options' => [
                    ['label' => 'a', 'text' => 'A text field', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Unique and non-null', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The same for every row', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A foreign key', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In LiDAR data, "Point Cloud" refers to:', 'answer' => 'A set of 3D coordinates', 'explanation' => 'A point cloud is a massive collection of 3D points (X, Y, Z) generated by a laser scanner, representing the external surface of objects.',
                'options' => [
                    ['label' => 'a', 'text' => 'A raster image', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A set of lines', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A database of names', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A set of 3D coordinates', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The spatial analysis operation that identifies areas of influence around a point, line, or polygon is:', 'answer' => 'Buffering', 'explanation' => 'Buffering creates a zone of a specified distance around a geometric feature to analyze its immediate surroundings.',
                'options' => [
                    ['label' => 'a', 'text' => 'Buffering', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Clipping', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Intersecting', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Merging', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A spatial interpolation method that assumes that things that are closer together are more alike than those that are farther apart is:', 'answer' => 'Inverse Distance Weighting (IDW)', 'explanation' => 'Inverse Distance Weighting (IDW) is a deterministic interpolation method based on the principle of spatial dependence, where the influence of a known point decreases with distance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Kriging', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Inverse Distance Weighting (IDW)', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Spline', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Trend Surface', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a common application of "Synthetic Aperture Radar" (SAR)?', 'answer' => 'Monitoring through cloud cover', 'explanation' => 'SAR is an active sensor that can penetrate clouds and smoke, making it ideal for monitoring floods, oil spills, and land deformation regardless of weather conditions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Measuring leaf chlorophyll', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Estimating water temperature', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monitoring through cloud cover', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Counting urban vehicles', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The "Interoperability" of GIS data refers to the ability to:', 'answer' => 'Exchange data between different software', 'explanation' => 'Interoperability allows different GIS software and systems to share, exchange, and use data seamlessly, often facilitated by open standards like those from the OGC.',
                'options' => [
                    ['label' => 'a', 'text' => 'Exchange data between different software', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Store data in a single file', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encrypt sensitive data', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Automate data collection', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the "WMS" (Web Map Service) protocol used for?', 'answer' => 'Serving map images over the web', 'explanation' => 'WMS is an international standard for serving georeferenced map images (like PNG or JPEG) over the internet from a GIS database.',
                'options' => [
                    ['label' => 'a', 'text' => 'Editing vector data online', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Downloading raw satellite data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Managing database users', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Serving map images over the web', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The process of converting raster data into vector data (points, lines, or polygons) is called:', 'answer' => 'Vectorization', 'explanation' => 'Vectorization (or raster-to-vector conversion) involves tracing the edges of pixels to create discrete geometric shapes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Digitization', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Vectorization', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Scanning', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Georeferencing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An "Overlay Analysis" that combines two layers and keeps only the features that are common to both is a:', 'answer' => 'Intersect', 'explanation' => 'An Intersect operation performs a geometric "AND" to identify the spatial overlap between two datasets.',
                'options' => [
                    ['label' => 'a', 'text' => 'Union', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Identity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Intersect', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Symmetrical Difference', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which component of a GPS receiver is responsible for calculating the distance to a satellite?', 'answer' => 'The clock/oscillator', 'explanation' => 'The receiver calculates the "pseudo-range" by measuring the time delay between when a signal was sent by the satellite and when it was received.',
                'options' => [
                    ['label' => 'a', 'text' => 'The clock/oscillator', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The antenna', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The display screen', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The battery', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Foreign Key" in a database table is used to:', 'answer' => 'Create a relationship between tables', 'explanation' => 'Foreign keys establish and enforce a link between data in two tables, typically pointing to the Primary Key of another table.',
                'options' => [
                    ['label' => 'a', 'text' => 'Uniquely identify a record', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Create a relationship between tables', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Sort the data alphabetically', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Calculate statistical means', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The "Radiometric Resolution" of a sensor refers to:', 'answer' => 'Number of brightness levels (bit-depth)', 'explanation' => 'Radiometric resolution is the sensors ability to distinguish fine differences in energy (intensity); it is usually measured in bits (e.g., 8-bit, 11-bit, 16-bit).',
                'options' => [
                    ['label' => 'a', 'text' => 'Pixel size on the ground', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Revisit time', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Wavelength range', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Number of brightness levels (bit-depth)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In cartography, "Small Scale" maps are typically used to show:', 'answer' => 'Continents or the whole world', 'explanation' => 'Small-scale maps (like a world atlas) cover very large geographic areas but provide very little local detail.',
                'options' => [
                    ['label' => 'a', 'text' => 'Continents or the whole world', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Individual street blocks', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A specific building site', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A local park layout', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'topic_id' => 1, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
