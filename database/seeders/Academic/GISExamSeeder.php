<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GISExamSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $examTitle = 'GIS Exit Exam 2018';
        
        // 1. Get or Create Category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'category_name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }

        // 2. Create Exam
        DB::table('exams')->where('exam_title', $examTitle)->delete();
        $examId = DB::table('exams')->insertGetId([
            'exam_title' => $examTitle,
            'category_id' => $categoryId,
            'department_id' => null,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => $now,
            'updated_at' => $now
        ]);

        // 3. Questions Data
        $questions = [
            [
                'topic' => "GIS Core Concepts",
                'text' => "Which of the following is NOT a core component of a Geographic Information System?",
                'explanation' => "Which of the following is NOT a core component of a Geographic Information System?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Hardware", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "A data model that represents geographic features as a series of discrete points, lines, and polygons is known as:",
                'explanation' => "A data model that represents geographic features as a series of discrete points, lines, and polygons is known as:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Vector data model", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "In a raster data model, the smallest unit of information is a:",
                'explanation' => "In a raster data model, the smallest unit of information is a:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Vertex", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Coordinate Systems & Projections",
                'text' => "Which coordinate system uses latitude and longitude to specify locations on the Earth’s surface?",
                'explanation' => "Which coordinate system uses latitude and longitude to specify locations on the Earth’s surface?",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Projected Coordinate System", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Coordinate Systems & Projections",
                'text' => "The process of transforming the 3D curved surface of the Earth onto a 2D flat map is called:",
                'explanation' => "The process of transforming the 3D curved surface of the Earth onto a 2D flat map is called:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Map projection", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "GIS Core Concepts",
                'text' => "What does the acronym \"GIS\" stand for?",
                'explanation' => "What does the acronym \"GIS\" stand for?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Geological Information System", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "GIS Databases",
                'text' => "A systematic collection of data that is organized so that it can be easily accessed, managed, and updated is a:",
                'explanation' => "A systematic collection of data that is organized so that it can be easily accessed, managed, and updated is a:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Spreadsheet", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "Which of the following is an advantage of the vector data model over the raster data model?",
                'explanation' => "Which of the following is an advantage of the vector data model over the raster data model?",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "High geographic accuracy for discrete features", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Coordinate Systems & Projections",
                'text' => "A reference surface used to define the shape and size of the Earth for mapping purposes is a:",
                'explanation' => "A reference surface used to define the shape and size of the Earth for mapping purposes is a:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Spheroid", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Cartography",
                'text' => "The relationship between the distance on a map and the actual distance on the ground is known as:",
                'explanation' => "The relationship between the distance on a map and the actual distance on the ground is known as:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Legend", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "The set of rules that defines how geographic features share a common relative location is known as:",
                'explanation' => "The set of rules that defines how geographic features share a common relative location is known as:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Georeferencing", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "GIS Databases",
                'text' => "Information that describes the characteristics of geographic features, usually stored in a table, is called:",
                'explanation' => "Information that describes the characteristics of geographic features, usually stored in a table, is called:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Attribute data", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Spatial Analysis",
                'text' => "Which spatial analysis operation involves creating a zone of a specified distance around a geographic feature?",
                'explanation' => "Which spatial analysis operation involves creating a zone of a specified distance around a geographic feature?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Clipping", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "GIS Core Concepts",
                'text' => "The degree to which data matches the real world is referred to as:",
                'explanation' => "The degree to which data matches the real world is referred to as:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Precision", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Spatial Analysis",
                'text' => "The process of combining two or more spatial data layers to create a new output layer is known as:",
                'explanation' => "The process of combining two or more spatial data layers to create a new output layer is known as:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Overlay analysis", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "In a GIS, \"spaghetti data\" refers to vector data that:",
                'explanation' => "In a GIS, \"spaghetti data\" refers to vector data that:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Contains smooth curves", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "GIS Databases",
                'text' => "A unique identifier used to link spatial data with attribute data is called a:",
                'explanation' => "A unique identifier used to link spatial data with attribute data is called a:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Foreign key", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Spatial Analysis",
                'text' => "What is the main purpose of \"Spatial Interpolation\"?",
                'explanation' => "What is the main purpose of \"Spatial Interpolation\"?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "To measure distances", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "GIS Databases",
                'text' => "Data about data, which provides information on the source, quality, and creation date of a dataset, is:",
                'explanation' => "Data about data, which provides information on the source, quality, and creation date of a dataset, is:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Metadata", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "Which of the following is an example of a \"Topological Error\"?",
                'explanation' => "Which of the following is an example of a \"Topological Error\"?",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Low resolution", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "A common file format for storing vector data, developed by ESRI, is the:",
                'explanation' => "A common file format for storing vector data, developed by ESRI, is the:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "GeoJSON", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "GIS Databases",
                'text' => "A relationship between two tables where one record in the first table corresponds to many records in the second table is:",
                'explanation' => "A relationship between two tables where one record in the first table corresponds to many records in the second table is:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "One-to-many", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Remote Sensing",
                'text' => "The process of capturing information about the Earth’s surface from a distance using sensors is:",
                'explanation' => "The process of capturing information about the Earth’s surface from a distance using sensors is:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Photogrammetry", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Remote Sensing",
                'text' => "Which type of remote sensing sensor provides its own source of energy (e.g., Radar or LiDAR)?",
                'explanation' => "Which type of remote sensing sensor provides its own source of energy (e.g., Radar or LiDAR)?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Passive sensor", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Coordinate Systems & Projections",
                'text' => "A system of satellites used to determine precise coordinates on the Earth’s surface is:",
                'explanation' => "A system of satellites used to determine precise coordinates on the Earth’s surface is:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "GIS", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Cartography",
                'text' => "A map that uses different colors or shading to represent the average values of a variable in a specific area is a:",
                'explanation' => "A map that uses different colors or shading to represent the average values of a variable in a specific area is a:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Choropleth map", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Spatial Analysis",
                'text' => "What is the primary function of \"Reclassification\" in spatial analysis?",
                'explanation' => "What is the primary function of \"Reclassification\" in spatial analysis?",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "To smooth data", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Remote Sensing",
                'text' => "The smallest area on the ground that can be distinguished as a separate unit in a remote sensing image is:",
                'explanation' => "The smallest area on the ground that can be distinguished as a separate unit in a remote sensing image is:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Spectral resolution", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "Which of the following is a key characteristic of the \"Geodatabase\" model?",
                'explanation' => "Which of the following is a key characteristic of the \"Geodatabase\" model?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Only stores raster data", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Cartography",
                'text' => "In cartography, the \"Map Legend\" is used to:",
                'explanation' => "In cartography, the \"Map Legend\" is used to:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Explain map symbols", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "GIS Core Concepts",
                'text' => "Which of the following is a widely used open-source Desktop GIS software?",
                'explanation' => "Which of the following is a widely used open-source Desktop GIS software?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "ArcGIS Pro", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Remote Sensing",
                'text' => "The process of assigning geographic coordinates to an image or a dataset that lacks spatial reference is:",
                'explanation' => "The process of assigning geographic coordinates to an image or a dataset that lacks spatial reference is:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Georeferencing", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Spatial Analysis",
                'text' => "A spatial analysis technique used to identify clusters of high or low values in a dataset is:",
                'explanation' => "A spatial analysis technique used to identify clusters of high or low values in a dataset is:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Overlay Analysis", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Remote Sensing",
                'text' => "Which part of the electromagnetic spectrum is commonly used in remote sensing to monitor vegetation health?",
                'explanation' => "Which part of the electromagnetic spectrum is commonly used in remote sensing to monitor vegetation health?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "X-rays", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "GIS Core Concepts",
                'text' => "\"Completeness\" in GIS data quality refers to:",
                'explanation' => "\"Completeness\" in GIS data quality refers to:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Geometric accuracy", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Coordinate Systems & Projections",
                'text' => "Which of the following is a common map projection that preserves directions and shapes of small areas, but distorts size?",
                'explanation' => "Which of the following is a common map projection that preserves directions and shapes of small areas, but distorts size?",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Mercator", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "A \"TIN\" (Triangulated Irregular Network) is a vector-based representation of:",
                'explanation' => "A \"TIN\" (Triangulated Irregular Network) is a vector-based representation of:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Land use classes", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Remote Sensing",
                'text' => "In remote sensing, \"Temporal Resolution\" refers to:",
                'explanation' => "In remote sensing, \"Temporal Resolution\" refers to:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Pixel size", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "GIS Databases",
                'text' => "The process of cleaning and organizing data to ensure it follows a specific structure and rules is:",
                'explanation' => "The process of cleaning and organizing data to ensure it follows a specific structure and rules is:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Data entry", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Spatial Analysis",
                'text' => "Which analysis tool would you use to determine the shortest path between two points in a road network?",
                'explanation' => "Which analysis tool would you use to determine the shortest path between two points in a road network?",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Network Analysis", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "A \"Quadtree\" is a spatial data structure used to store and index:",
                'explanation' => "A \"Quadtree\" is a spatial data structure used to store and index:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Vector data", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Coordinate Systems & Projections",
                'text' => "Which of the following is a significant source of error in GPS measurements?",
                'explanation' => "Which of the following is a significant source of error in GPS measurements?",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Atmospheric interference", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Cartography",
                'text' => "A map that distorts the size of geographic areas to reflect a specific variable (like population or GDP) is a:",
                'explanation' => "A map that distorts the size of geographic areas to reflect a specific variable (like population or GDP) is a:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Topographic map", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Remote Sensing",
                'text' => "The process of grouping pixels in a remote sensing image into meaningful categories based on their spectral signatures is:",
                'explanation' => "The process of grouping pixels in a remote sensing image into meaningful categories based on their spectral signatures is:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Georeferencing", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Data Models",
                'text' => "Which of the following represents a \"Continuous\" geographic phenomenon?",
                'explanation' => "Which of the following represents a \"Continuous\" geographic phenomenon?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "A city boundary", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Spatial Analysis",
                'text' => "In GIS, a \"Viewshed Analysis\" is used to determine:",
                'explanation' => "In GIS, a \"Viewshed Analysis\" is used to determine:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Visible areas from a point", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Remote Sensing",
                'text' => "Which type of remote sensing classification requires the user to provide \"training sites\" or sample areas?",
                'explanation' => "Which type of remote sensing classification requires the user to provide \"training sites\" or sample areas?",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Unsupervised classification", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "GIS Databases",
                'text' => "A \"Relational Database Management System\" (RDBMS) organizes data into:",
                'explanation' => "A \"Relational Database Management System\" (RDBMS) organizes data into:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "A hierarchy of folders", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Cartography",
                'text' => "What is the primary purpose of \"Generalization\" in cartography?",
                'explanation' => "What is the primary purpose of \"Generalization\" in cartography?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "To increase detail", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "GIS Core Concepts",
                'text' => "Which of the following is a primary data source for a GIS?",
                'explanation' => "Which of the following is a primary data source for a GIS?",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Direct field survey", 'is_correct' => true],
                ]
            ],
        ];

        // 4. Insert Questions and Options
        foreach ($questions as $qData) {
            $topicId = DB::table('topics')->where('topic_name', $qData['topic'])->value('id');
            if (!$topicId) {
                $topicId = DB::table('topics')->insertGetId([
                    'topic_name' => $qData['topic'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }

            $questionId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'topic_id' => $topicId,
                'question_text' => $qData['text'],
                'explanation' => $qData['explanation'],
                'answer' => $qData['answer'],
                'question_type' => 'multiple_choice',
                'approved' => 1,
                'points' => 1,
                'created_by' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);

            foreach ($qData['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $opt['label'],
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
        }
    }
}