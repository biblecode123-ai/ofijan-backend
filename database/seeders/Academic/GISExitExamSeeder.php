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
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "Which of the following is NOT a core component of a Geographic Information System?", 'answer' => "d", 'explanation' => "While social media can provide data, the five core components of GIS are Hardware, Software, Data, People, and Methods.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A data model that represents geographic features as a series of discrete points, lines, and polygons is known as:", 'answer' => "a", 'explanation' => "The vector data model uses coordinates to define explicit boundaries and shapes, making it ideal for discrete features like roads or property lines.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In a raster data model, the smallest unit of information is a:", 'answer' => "b", 'explanation' => "A pixel (or cell) represents a specific area on the ground and holds a single value representing a characteristic of that location.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which coordinate system uses latitude and longitude to specify locations on the Earth’s surface?", 'answer' => "c", 'explanation' => "The Geographic Coordinate System (GCS) uses a three-dimensional spherical surface to define locations in degrees, minutes, and seconds.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of transforming the 3D curved surface of the Earth onto a 2D flat map is called:", 'answer' => "a", 'explanation' => "Map projection is the mathematical transformation required to flatten the globe, which inevitably introduces some level of distortion.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What does the acronym \"GIS\" stand for?", 'answer' => "b", 'explanation' => "Geographic Information System is the correct term for the framework used to gather, manage, and analyze spatial and geographic data.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A systematic collection of data that is organized so that it can be easily accessed, managed, and updated is a:", 'answer' => "d", 'explanation' => "A database is the underlying structure that stores the attribute information linked to geographic features in a GIS.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is an advantage of the vector data model over the raster data model?", 'answer' => "a", 'explanation' => "Vector models provide higher geographic accuracy for discrete features and are more efficient for storing topological relationships.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A reference surface used to define the shape and size of the Earth for mapping purposes is a:", 'answer' => "c", 'explanation' => "A datum (such as WGS84) provides the frame of reference for measuring locations on the Earth’s surface.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The relationship between the distance on a map and the actual distance on the ground is known as:", 'answer' => "b", 'explanation' => "Map scale is typically expressed as a ratio (e.g., 1:50,000) to indicate the level of reduction from reality.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The set of rules that defines how geographic features share a common relative location is known as:", 'answer' => "c", 'explanation' => "Topology establishes the geometric relationships (adjacency, containment, connectivity) between spatial features, independent of their coordinates.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Information that describes the characteristics of geographic features, usually stored in a table, is called:", 'answer' => "a", 'explanation' => "Attribute data provides the \"what\" for every \"where\" in a GIS, describing properties like name, population, or land use type.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which spatial analysis operation involves creating a zone of a specified distance around a geographic feature?", 'answer' => "b", 'explanation' => "Buffering creates a new polygon representing the area within a set proximity of a point, line, or area feature.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The degree to which data matches the real world is referred to as:", 'answer' => "d", 'explanation' => "Accuracy is a measure of how close a map distance or coordinate is to its actual value on the Earth’s surface.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of combining two or more spatial data layers to create a new output layer is known as:", 'answer' => "a", 'explanation' => "Overlay analysis (like Intersect or Union) integrates different data sets to find spatial coincidences or relationships.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In a GIS, \"spaghetti data\" refers to vector data that:", 'answer' => "c", 'explanation' => "Spaghetti data lacks topological relationships, meaning lines may overlap or cross without being mathematically connected at intersections.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A unique identifier used to link spatial data with attribute data is called a:", 'answer' => "b", 'explanation' => "A Primary Key (or Feature ID) ensures that each record in the attribute table is correctly associated with exactly one geographic feature.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the main purpose of \"Spatial Interpolation\"?", 'answer' => "d", 'explanation' => "Interpolation is used to estimate unknown values for locations based on a set of known sample points (e.g., predicting rainfall between weather stations).",
                'options' => [
                ]
            ],
            [
                'question_text' => "Data about data, which provides information on the source, quality, and creation date of a dataset, is:", 'answer' => "a", 'explanation' => "Metadata is essential for understanding the context and limitations of a geographic dataset before using it for analysis.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is an example of a \"Topological Error\"?", 'answer' => "c", 'explanation' => "Dangles (undershoots or overshoots) occur when lines that should connect fail to do so, breaking the network logic.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A common file format for storing vector data, developed by ESRI, is the:", 'answer' => "b", 'explanation' => "The Shapefile (.shp) is an industry-standard format for storing the geometric location and attribute information of geographic features.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A relationship between two tables where one record in the first table corresponds to many records in the second table is:", 'answer' => "a", 'explanation' => "A One-to-Many relationship is common in GIS, such as one \"County\" polygon linked to many \"Demographic\" records over different years.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of capturing information about the Earth’s surface from a distance using sensors is:", 'answer' => "c", 'explanation' => "Remote Sensing utilizes satellites or aircraft to collect data through electromagnetic radiation without making physical contact.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which type of remote sensing sensor provides its own source of energy (e.g., Radar or LiDAR)?", 'answer' => "b", 'explanation' => "Active sensors emit radiation to \"illuminate\" the target and then measure the energy reflected back, allowing for night-time operation.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A system of satellites used to determine precise coordinates on the Earth’s surface is:", 'answer' => "d", 'explanation' => "The Global Positioning System (GPS), part of GNSS, allows receivers to calculate 3D position (lat/long/alt) by timing signals from multiple satellites.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A map that uses different colors or shading to represent the average values of a variable in a specific area is a:", 'answer' => "a", 'explanation' => "Choropleth maps are essential for visualizing statistical data (like population density) across predefined geographic areas like districts.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the primary function of \"Reclassification\" in spatial analysis?", 'answer' => "c", 'explanation' => "Reclassification involves assigning new values to an existing dataset based on a specific rule, often to simplify data for further modeling.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a key characteristic of the \"Geodatabase\" model?", 'answer' => "d", 'explanation' => "Geodatabases (like those in ArcGIS) allow for the storage of both spatial and non-spatial data within a single relational database management system.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In cartography, the \"Map Legend\" is used to:", 'answer' => "a", 'explanation' => "The legend provides a key to the symbols, colors, and line types used on the map, making the data readable for the user.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a widely used open-source Desktop GIS software?", 'answer' => "b", 'explanation' => "QGIS (Quantum GIS) is the leading free and open-source desktop GIS application, supporting numerous vector, raster, and database formats.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of assigning geographic coordinates to an image or a dataset that lacks spatial reference is:", 'answer' => "a", 'explanation' => "Georeferencing involves aligning unreferenced data (like a scanned paper map) to a known coordinate system using control points.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A spatial analysis technique used to identify clusters of high or low values in a dataset is:", 'answer' => "c", 'explanation' => "Hot Spot Analysis (Getis-Ord Gi*) calculates statistically significant spatial clusters of high values (hot spots) and low values (cold spots).",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which part of the electromagnetic spectrum is commonly used in remote sensing to monitor vegetation health?", 'answer' => "d", 'explanation' => "Near-Infrared (NIR) is strongly reflected by healthy chlorophyll, making it the primary band for calculating indices like NDVI.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Completeness\" in GIS data quality refers to:", 'answer' => "b", 'explanation' => "Completeness measures whether all required features and attributes for a specific area and time are present in the dataset.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a common map projection that preserves directions and shapes of small areas, but distorts size?", 'answer' => "a", 'explanation' => "The Mercator projection is a conformal projection widely used for navigation because it represents lines of constant course as straight segments.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"TIN\" (Triangulated Irregular Network) is a vector-based representation of:", 'answer' => "c", 'explanation' => "TINs represent surface morphology (elevation) using a network of non-overlapping triangles, allowing for varying levels of detail based on terrain complexity.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In remote sensing, \"Temporal Resolution\" refers to:", 'answer' => "d", 'explanation' => "Temporal resolution is the revisit time—the frequency with which a sensor captures imagery of the exact same location on Earth.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of cleaning and organizing data to ensure it follows a specific structure and rules is:", 'answer' => "b", 'explanation' => "Data normalization or standardization reduces redundancy and improves data integrity within a GIS database.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which analysis tool would you use to determine the shortest path between two points in a road network?", 'answer' => "a", 'explanation' => "Network Analysis uses connectivity and impedance (like distance or travel time) to solve routing and allocation problems.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Quadtree\" is a spatial data structure used to store and index:", 'answer' => "b", 'explanation' => "Quadtrees are a method of hierarchical space partitioning, commonly used to compress and index raster data by recursively dividing regions into four quadrants.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a significant source of error in GPS measurements?", 'answer' => "a", 'explanation' => "Atmospheric interference (ionospheric and tropospheric delay) slows down the satellite signal, leading to errors in distance calculation.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A map that distorts the size of geographic areas to reflect a specific variable (like population or GDP) is a:", 'answer' => "c", 'explanation' => "A Cartogram intentionally replaces geographic area with a thematic variable to emphasize the scale of that variable rather than true land area.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of grouping pixels in a remote sensing image into meaningful categories based on their spectral signatures is:", 'answer' => "d", 'explanation' => "Image classification (Supervised or Unsupervised) converts raw spectral data into thematic maps, such as land cover types.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In GIS, a \"Viewshed Analysis\" is used to determine:", 'answer' => "a", 'explanation' => "Viewshed analysis uses a digital elevation model (DEM) to calculate all areas that are visible from a specific observer point.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which type of remote sensing classification requires the user to provide \"training sites\" or sample areas?", 'answer' => "c", 'explanation' => "In Supervised Classification, the analyst \"trains\" the software to recognize specific spectral signatures by selecting known areas of interest.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Relational Database Management System\" (RDBMS) organizes data into:", 'answer' => "b", 'explanation' => "An RDBMS stores data in tables consisting of rows (records) and columns (attributes), which can be linked via keys.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the primary purpose of \"Generalization\" in cartography?", 'answer' => "d", 'explanation' => "Generalization simplifies map features (like smoothing a jagged coastline) to maintain clarity as the map scale decreases.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a primary data source for a GIS?", 'answer' => "a", 'explanation' => "Field surveys (using GPS or traditional surveying) are primary sources, whereas scanned maps or published census data are secondary sources.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A data structure that represents a surface as a set of contiguous, non-overlapping triangles is a:", 'answer' => "c", 'explanation' => "A Triangulated Irregular Network (TIN) uses triangular facets to model terrain, efficiently handling areas with varying levels of topographic detail.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The use of different symbol sizes to represent the magnitude of a variable at specific points is called:", 'answer' => "b", 'explanation' => "Proportional (or graduated) symbols change in size based on the attribute value, such as larger circles representing cities with higher populations.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Projected Coordinate System\" is always based on a:", 'answer' => "d", 'explanation' => "Every projected system (2D) must be derived from a Geographic Coordinate System (3D), which provides the underlying spherical coordinates and datum.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the primary goal of \"Suitability Analysis\" in GIS?", 'answer' => "a", 'explanation' => "Suitability analysis (or land-use suitability) involves weighing and overlaying multiple criteria to find the best location for a specific purpose.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"NDVI\" (Normalized Difference Vegetation Index) is calculated using which two spectral bands?", 'answer' => "c", 'explanation' => "NDVI uses the Red and Near-Infrared (NIR) bands to quantify vegetation greenness based on how plants reflect and absorb these wavelengths.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Join\" operation in a GIS database links two tables based on a:", 'answer' => "b", 'explanation' => "Joins require a common attribute field (key) present in both tables to append the data from one table to another.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a \"Secondary\" data collection method?", 'answer' => "d", 'explanation' => "Secondary data collection involves using existing sources like digitized historical maps, whereas GPS surveys or direct sensors are primary sources.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In map design, \"Visual Hierarchy\" refers to:", 'answer' => "a", 'explanation' => "Visual hierarchy is the arrangement of map elements to guide the viewer’s attention toward the most important information first.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which data model is generally more efficient for performing complex pathfinding and network analysis?", 'answer' => "b", 'explanation' => "The vector data model is superior for networks because it explicitly stores topology and connectivity between points and lines.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a common vector file format used for web-based mapping and data exchange?", 'answer' => "c", 'explanation' => "GeoJSON is a lightweight, text-based format for encoding geographic data structures, widely used in web applications.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A statistical measure used to determine the degree of spatial autocorrelation in a dataset is:", 'answer' => "a", 'explanation' => "Moran’s I is a classic spatial statistic used to measure how much a feature is similar to its neighbors across a space.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A satellite that orbits the Earth at the same rate the Earth rotates, appearing stationary over a fixed point, is in:", 'answer' => "b", 'explanation' => "Geostationary orbits are essential for weather monitoring and communications because they provide continuous coverage of a specific region.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Dissolve\" tool in GIS is used to:", 'answer' => "d", 'explanation' => "Dissolving aggregates features based on a specific attribute, removing the boundaries between adjacent polygons that share the same value.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The UTM (Universal Transverse Mercator) system divides the Earth into how many longitudinal zones?", 'answer' => "c", 'explanation' => "The UTM system uses 60 zones, each 6 degrees of longitude wide, to provide a high-accuracy projected coordinate system globally.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a primary disadvantage of the \"Raster\" data model?", 'answer' => "a", 'explanation' => "Raster files can become extremely large as resolution increases, and they often suffer from \"stair-stepping\" aliasing at edges.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of removing atmospheric effects (like haze) from satellite imagery is called:", 'answer' => "b", 'explanation' => "Atmospheric correction ensures that the spectral values in an image represent the actual reflectance of the Earth’s surface.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In a GIS database, \"Cardinality\" refers to:", 'answer' => "c", 'explanation' => "Cardinality describes the numeric relationship between records in joined or related tables (e.g., 1:1, 1:N, M:N).",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the standard North arrow orientation for most conventional maps?", 'answer' => "a", 'explanation' => "By convention, maps are oriented so that North is at the top of the page unless otherwise specified.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Spatial Join\" differs from an attribute join because it links tables based on:", 'answer' => "d", 'explanation' => "Spatial joins use location and geometric overlap (e.g., \"contains\" or \"within\") rather than a common text or numeric ID.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which map scale is considered a \"Large Scale\" map?", 'answer' => "a", 'explanation' => "A large-scale map (e.g., 1:5,000) shows a small area with high detail, whereas a small-scale map (e.g., 1:250,000) shows a large area with less detail.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"FGDC\" (Federal Geographic Data Committee) is primarily known for developing standards for:", 'answer' => "b", 'explanation' => "The FGDC is responsible for the Content Standard for Digital Geospatial Metadata (CSDGM), ensuring data documentation is consistent.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What does the acronym \"LiDAR\" stand for?", 'answer' => "c", 'explanation' => "Light Detection and Ranging (LiDAR) is an active remote sensing technology that uses laser pulses to measure distances and create high-resolution 3D models.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In spatial analysis, \"Interpolation\" is used to:", 'answer' => "d", 'explanation' => "Interpolation predicts values for cells in a raster from a limited number of sample data points, commonly used for elevation or rainfall surfaces.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which topological rule ensures that there are no gaps or overlaps between adjacent polygons?", 'answer' => "b", 'explanation' => "The \"Must Not Have Gaps\" and \"Must Not Overlap\" rules are critical for maintaining the integrity of parcel or administrative boundary data.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Hyperspectral\" sensor is characterized by:", 'answer' => "a", 'explanation' => "Hyperspectral sensors collect data in hundreds of very narrow, contiguous spectral bands, allowing for the identification of specific materials.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The height of a point measured relative to a mathematical model of the Earth (the ellipsoid) is the:", 'answer' => "c", 'explanation' => "Ellipsoidal height is measured along the normal to the ellipsoid, whereas orthometric height is measured relative to the geoid (sea level).",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Small-scale\" map would be most appropriate for showing:", 'answer' => "d", 'explanation' => "Small-scale maps cover vast areas like entire continents or the whole world, offering a generalized view of geography.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Database Index\" is used primarily to:", 'answer' => "b", 'explanation' => "Indices are data structures that improve the speed of data retrieval operations on a database table at the cost of additional storage.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a \"Local\" operation in raster analysis?", 'answer' => "a", 'explanation' => "Local operations compute a daily output value for each cell as a function of the value(s) for that same cell location in the input layers.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The ethical responsibility of a GIS professional regarding data privacy includes:", 'answer' => "b", 'explanation' => "GIS professionals must ensure that spatial data does not violate individual privacy, especially when dealing with sensitive information like health records or exact home locations.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In GIS, \"Precision\" refers to:", 'answer' => "c", 'explanation' => "Precision is the level of detail or the number of decimal places used in a measurement, whereas accuracy is how close that measurement is to the true value.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Digital Surface Model\" (DSM) differs from a \"Digital Elevation Model\" (DEM) because it includes:", 'answer' => "a", 'explanation' => "A DSM captures the natural and built features on the Earths surface (like trees and buildings), while a DEM represents the bare ground (topography) only.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which satellite sensor is specifically designed for high-resolution commercial Earth observation?", 'answer' => "d", 'explanation' => "WorldView-3 is a high-resolution commercial satellite capable of capturing imagery with a spatial resolution of 0.31 meters.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the result of a \"Boolean AND\" operation in a raster overlay analysis?", 'answer' => "b", 'explanation' => "A Boolean AND operation (Intersection) returns a value of 1 only where all input criteria are met simultaneously.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Geoid\" is a model of the Earth based on:", 'answer' => "c", 'explanation' => "The Geoid is a model of global mean sea level that is used to measure precise surface elevations, influenced by the Earths gravity.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which map scale is considered \"Large Scale\"?", 'answer' => "a", 'explanation' => "Large-scale maps (e.g., 1:1,000) show a small area with a high level of detail, whereas small-scale maps (1:1,000,000) show large areas with less detail.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Primary Key\" in a database table must be:", 'answer' => "b", 'explanation' => "A primary key must contain unique values for every row and cannot contain null values, ensuring each record can be uniquely identified.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In LiDAR data, \"Point Cloud\" refers to:", 'answer' => "d", 'explanation' => "A point cloud is a massive collection of 3D points (X, Y, Z) generated by a laser scanner, representing the external surface of objects.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The spatial analysis operation that identifies areas of influence around a point, line, or polygon is:", 'answer' => "a", 'explanation' => "Buffering creates a zone of a specified distance around a geometric feature to analyze its immediate surroundings.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A spatial interpolation method that assumes that things that are closer together are more alike than those that are farther apart is:", 'answer' => "b", 'explanation' => "Inverse Distance Weighting (IDW) is a deterministic interpolation method based on the principle of spatial dependence, where the influence of a known point decreases with distance.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a common application of \"Synthetic Aperture Radar\" (SAR)?", 'answer' => "c", 'explanation' => "SAR is an active sensor that can penetrate clouds and smoke, making it ideal for monitoring floods, oil spills, and land deformation regardless of weather conditions.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Interoperability\" of GIS data refers to the ability to:", 'answer' => "a", 'explanation' => "Interoperability allows different GIS software and systems to share, exchange, and use data seamlessly, often facilitated by open standards like those from the OGC.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the \"WMS\" (Web Map Service) protocol used for?", 'answer' => "d", 'explanation' => "WMS is an international standard for serving georeferenced map images (like PNG or JPEG) over the internet from a GIS database.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of converting raster data into vector data (points, lines, or polygons) is called:", 'answer' => "b", 'explanation' => "Vectorization (or raster-to-vector conversion) involves tracing the edges of pixels to create discrete geometric shapes.",
                'options' => [
                ]
            ],
            [
                'question_text' => "An \"Overlay Analysis\" that combines two layers and keeps only the features that are common to both is a:", 'answer' => "c", 'explanation' => "An Intersect operation performs a geometric \"AND\" to identify the spatial overlap between two datasets.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which component of a GPS receiver is responsible for calculating the distance to a satellite?", 'answer' => "a", 'explanation' => "The receiver calculates the \"pseudo-range\" by measuring the time delay between when a signal was sent by the satellite and when it was received.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Foreign Key\" in a database table is used to:", 'answer' => "b", 'explanation' => "Foreign keys establish and enforce a link between data in two tables, typically pointing to the Primary Key of another table.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In cartography, \"Small Scale\" maps are typically used to show:", 'answer' => "a", 'explanation' => "Small-scale maps (like a world atlas) cover very large geographic areas but provide very little local detail.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The ability to access GIS software and data over the internet without local installation is known as:", 'answer' => "b", 'explanation' => "Cloud GIS (or SaaS) allows users to perform spatial analysis and mapping through a web browser, utilizing remote server resources.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a standardized format for exchanging metadata?", 'answer' => "c", 'explanation' => "The ISO 19115 standard is the international benchmark for geographic metadata, ensuring consistency in how spatial data is described.",
                'options' => [
                ]
            ],
            [
                'question_text' => "An \"Attribute\" in a GIS dataset represents:", 'answer' => "a", 'explanation' => "Attributes are non-spatial characteristics or descriptions of a geographic feature, stored in the columns of an attribute table.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the primary purpose of a \"Cost Path\" analysis?", 'answer' => "d", 'explanation' => "Cost Path analysis calculates the least-expensive way (in terms of distance, time, or money) to travel between locations across a cost surface.",
                'options' => [
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
