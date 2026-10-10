<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseFundamentalsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                "chapter" => "CHAPTER ONE",
                "title" => "Introduction to Database Systems",
                "topics" => [
                    [ "no" => "1.1", "title" => "Introduction" ],
                    [
                        "no" => "1.2",
                        "title" => "Data Handling Approach",
                        "subtopics" => [
                            [ "no" => "1.2.1", "title" => "Manual Data Handling Approach" ],
                            [ "no" => "1.2.2", "title" => "Traditional File-Based Data Handling Approach" ],
                            [ "no" => "1.2.3", "title" => "Database Data Handling Approach" ]
                        ]
                    ],
                    [
                        "no" => "1.3",
                        "title" => "Users and Actors of Database System",
                        "subtopics" => [
                            [ "no" => "1.3.1", "title" => "Database Designer" ],
                            [ "no" => "1.3.2", "title" => "Database Administrator" ],
                            [ "no" => "1.3.3", "title" => "Application Developers" ],
                            [ "no" => "1.3.4", "title" => "End-Users" ]
                        ]
                    ],
                    [
                        "no" => "1.4",
                        "title" => "Database Management System",
                        "subtopics" => [
                            [ "no" => "1.4.1", "title" => "Components and Interfaces of DBMS" ],
                            [ "no" => "1.4.2", "title" => "Functions of DBMS" ]
                        ]
                    ]
                ]
            ],
            [
                "chapter" => "CHAPTER TWO",
                "title" => "Database System Architecture",
                "topics" => [
                    [
                        "no" => "2.1",
                        "title" => "Database Architecture",
                        "subtopics" => [
                            [ "no" => "2.1.1", "title" => "Types of DBMS Architecture" ]
                        ]
                    ],
                    [
                        "no" => "2.2",
                        "title" => "Data Models and Conceptual Models",
                        "subtopics" => [
                            [ "no" => "2.2.1", "title" => "Data Models and Conceptual Models" ]
                        ]
                    ],
                    [
                        "no" => "2.3",
                        "title" => "Database Languages",
                        "subtopics" => [
                            [ "no" => "2.3.1", "title" => "Data Definition Language (DDL)" ],
                            [ "no" => "2.3.2", "title" => "Data Manipulation Language (DML)" ],
                            [ "no" => "2.3.3", "title" => "Transaction Control Language (TCL)" ],
                            [ "no" => "2.3.4", "title" => "Data Control Language (DCL)" ]
                        ]
                    ]
                ]
            ],
            [
                "chapter" => "CHAPTER THREE",
                "title" => "Database Modeling",
                "topics" => [
                    [ "no" => "3.1", "title" => "Database Development Life Cycle" ],
                    [
                        "no" => "3.2",
                        "title" => "The Entity-Relationship (ER) Model",
                        "subtopics" => [
                            [ "no" => "3.2.1", "title" => "Entity" ],
                            [ "no" => "3.2.2", "title" => "Attributes" ],
                            [ "no" => "3.2.3", "title" => "Entity Set and Keys" ],
                            [ "no" => "3.2.4", "title" => "Relationship" ],
                            [ "no" => "3.2.5", "title" => "Relationship Set" ],
                            [ "no" => "3.2.6", "title" => "Degree of Relationship" ],
                            [ "no" => "3.2.7", "title" => "Mapping Cardinalities" ]
                        ]
                    ],
                    [
                        "no" => "3.3",
                        "title" => "ER Diagram Representation",
                        "subtopics" => [
                            [ "no" => "3.3.1", "title" => "Entity" ],
                            [ "no" => "3.3.2", "title" => "Attributes" ],
                            [ "no" => "3.3.3", "title" => "Relationship" ]
                        ]
                    ],
                    [
                        "no" => "3.4",
                        "title" => "Mapping ER Models to Relational Tables",
                        "subtopics" => [
                            [ "no" => "3.4.1", "title" => "Mapping Entity" ],
                            [ "no" => "3.4.2", "title" => "Mapping Relationship" ],
                            [ "no" => "3.4.3", "title" => "Mapping Weak Entity Sets" ],
                            [ "no" => "3.4.4", "title" => "Mapping Hierarchical Entities" ]
                        ]
                    ],
                    [
                        "no" => "3.5",
                        "title" => "Enhanced Entity-Relationship (EER) Model",
                        "subtopics" => [
                            [ "no" => "3.5.1", "title" => "Subclass and Superclass" ],
                            [ "no" => "3.5.2", "title" => "Specialization and Generalization" ],
                            [ "no" => "3.5.3", "title" => "Category or Union" ],
                            [ "no" => "3.5.4", "title" => "Aggregation" ]
                        ]
                    ],
                    [
                        "no" => "3.6",
                        "title" => "The Relational Database Model",
                        "subtopics" => [
                            [ "no" => "3.6.1", "title" => "Concepts" ],
                            [ "no" => "3.6.2", "title" => "Constraints" ],
                            [ "no" => "3.6.3", "title" => "Key Constraints" ],
                            [ "no" => "3.6.4", "title" => "Domain Constraints" ],
                            [ "no" => "3.6.5", "title" => "Referential Integrity Constraints" ]
                        ]
                    ]
                ]
            ],
            [
                "chapter" => "CHAPTER FOUR",
                "title" => "Functional Dependency and Normalization",
                "topics" => [
                    [ "no" => "4.1", "title" => "Functional Dependency" ],
                    [
                        "no" => "4.2",
                        "title" => "Normalization",
                        "subtopics" => [
                            [ "no" => "4.2.1", "title" => "First Normal Form (1NF)" ],
                            [ "no" => "4.2.2", "title" => "Second Normal Form (2NF)" ],
                            [ "no" => "4.2.3", "title" => "Third Normal Form (3NF)" ]
                        ]
                    ],
                    [ "no" => "4.3", "title" => "Conclusion" ]
                ]
            ],
            [
                "chapter" => "CHAPTER FIVE",
                "title" => "Record Storage and Primary File Organization",
                "topics" => [
                    [
                        "no" => "5.1",
                        "title" => "File Storage System",
                        "subtopics" => [
                            [ "no" => "5.1.1", "title" => "Memory Hierarchy" ],
                            [ "no" => "5.1.2", "title" => "Magnetic Disks" ],
                            [ "no" => "5.1.3", "title" => "Redundant Array of Independent Disks (RAID)" ]
                        ]
                    ],
                    [
                        "no" => "5.2",
                        "title" => "File Structure",
                        "subtopics" => [
                            [ "no" => "5.2.1", "title" => "File Organization" ],
                            [ "no" => "5.2.2", "title" => "File Operations" ],
                            [ "no" => "5.2.3", "title" => "Indexing" ]
                        ]
                    ]
                ]
            ],
            [
                "chapter" => "CHAPTER SIX",
                "title" => "Relational Algebra and Relational Calculus",
                "topics" => [
                    [
                        "no" => "6.1",
                        "title" => "Relational Algebra",
                        "subtopics" => [
                            [ "no" => "6.1.1", "title" => "Fundamental Operations of Relational Algebra" ],
                            [ "no" => "6.1.2", "title" => "Additional Operations" ],
                            [ "no" => "6.1.3", "title" => "Extended Operations" ]
                        ]
                    ],
                    [
                        "no" => "6.2",
                        "title" => "Introduction to Relational Calculus",
                        "subtopics" => [
                            [ "no" => "6.2.1", "title" => "Domain Relational Calculus" ]
                        ]
                    ]
                ]
            ],
            [
                "chapter" => "CHAPTER SEVEN",
                "title" => "Structured Query Language (SQL)",
                "topics" => [
                    [
                        "no" => "7.1",
                        "title" => "Introduction",
                        "subtopics" => [
                            [ "no" => "7.1.1", "title" => "SQL Data Definition Language (DDL)" ],
                            [ "no" => "7.1.2", "title" => "SQL Data Manipulation Language (DML)" ]
                        ]
                    ],
                    [
                        "no" => "7.2",
                        "title" => "Schema Definition in SQL",
                        "subtopics" => [
                            [ "no" => "7.2.1", "title" => "Schema Creation and Modification" ],
                            [ "no" => "7.2.2", "title" => "Table Creation and Modification" ],
                            [ "no" => "7.2.3", "title" => "Index Creation and Modification" ],
                            [ "no" => "7.2.4", "title" => "INSERT, UPDATE, and DELETE" ],
                            [ "no" => "7.2.5", "title" => "Nested Subqueries and Complex Queries" ]
                        ]
                    ]
                ]
            ]
        ];

        foreach ($data as $chapterData) {
            $chapterId = DB::table('chapters')->insertGetId([
                'name' => $chapterData['title'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($chapterData['topics'] as $topicData) {
                $topicId = DB::table('topics')->insertGetId([
                    'chapter_id' => $chapterId,
                    'topic_name' => $topicData['title'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (isset($topicData['subtopics'])) {
                    foreach ($topicData['subtopics'] as $subtopicData) {
                        DB::table('sub_topics')->insert([
                            'topic_id' => $topicId,
                            'name' => $subtopicData['title'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
    }
}
