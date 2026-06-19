<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnteSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 88 - Topic 6140 (Historical Origin)
            ['id' => 1422, 'topic_id' => 6140, 'name' => 'Evolution of the Term Entrepreneur Across Economic Eras', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 88 - Topic 6141 (Definitions)
            ['id' => 1423, 'topic_id' => 6141, 'name' => 'Behavioral, Economic, and Managerial Perspectives', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 88 - Topic 6142 (Types of Entrepreneurs)
            ['id' => 1424, 'topic_id' => 6142, 'name' => 'Innovating and Imitating Entrepreneurs', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1425, 'topic_id' => 6142, 'name' => 'Fabian and Drone Entrepreneurs', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 88 - Topic 6143 (Role in Economic Development)
            ['id' => 1426, 'topic_id' => 6143, 'name' => 'Wealth Creation and Employment Generation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1427, 'topic_id' => 6143, 'name' => 'Industrialization', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 88 - Topic 6144 (Competence and Environment)
            ['id' => 1428, 'topic_id' => 6144, 'name' => 'Core Entrepreneurial Competencies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1429, 'topic_id' => 6144, 'name' => 'External Environmental Factors', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 88 - Topic 6145 (Entrepreneurial Mindset)
            ['id' => 1430, 'topic_id' => 6145, 'name' => 'Traits and Characteristics of Successful Entrepreneurs', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1431, 'topic_id' => 6145, 'name' => 'Attitudes and Mindset Shifts', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 88 - Topic 6146 (Creativity, Innovation)
            ['id' => 1432, 'topic_id' => 6146, 'name' => 'Creativity Process', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1433, 'topic_id' => 6146, 'name' => 'Types of Innovation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1434, 'topic_id' => 6146, 'name' => 'Turning Ideas into Ventures', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 89 - Topic 6147 (Business Planning Concept)
            ['id' => 1435, 'topic_id' => 6147, 'name' => 'Importance and Purpose of Business Planning', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 89 - Topic 6148 (Business Plan Components)
            ['id' => 1436, 'topic_id' => 6148, 'name' => 'Executive Summary and Market Analysis', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1437, 'topic_id' => 6148, 'name' => 'Operational, Organizational, and Financial Plans', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 89 - Topic 6149 (Feasibility Analysis)
            ['id' => 1438, 'topic_id' => 6149, 'name' => 'Technical and Commercial Feasibility', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1439, 'topic_id' => 6149, 'name' => 'Financial Feasibility', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 90 - Topic 6150 (Forms of Business Ownership)
            ['id' => 1440, 'topic_id' => 6150, 'name' => 'Sole Proprietorship and Partnership', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1441, 'topic_id' => 6150, 'name' => 'Corporations and Cooperatives', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 90 - Topic 6151 (Financing)
            ['id' => 1442, 'topic_id' => 6151, 'name' => 'Debt vs Equity Financing', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1443, 'topic_id' => 6151, 'name' => 'Internal and External Sources of Capital', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 90 - Topic 6152 (Legal and Regulatory)
            ['id' => 1444, 'topic_id' => 6152, 'name' => 'Business Registration, Licensing, and Taxation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1445, 'topic_id' => 6152, 'name' => 'Intellectual Property Rights in Ethiopia', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 91 - Topic 6153 (Product Life Cycle)
            ['id' => 1446, 'topic_id' => 6153, 'name' => 'Introduction and Growth Stages', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1447, 'topic_id' => 6153, 'name' => 'Maturity and Decline Stages', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 91 - Topic 6154 (New Product Development)
            ['id' => 1448, 'topic_id' => 6154, 'name' => 'Idea Generation, Screening, and Concept Testing', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1449, 'topic_id' => 6154, 'name' => 'Business Analysis, Prototyping, and Test Marketing', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 92 - Topic 6155 (Marketing Mix)
            ['id' => 1450, 'topic_id' => 6155, 'name' => 'Product and Price Strategies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1451, 'topic_id' => 6155, 'name' => 'Place (Distribution) and Promotion Strategies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 92 - Topic 6156 (Market Segmentation)
            ['id' => 1452, 'topic_id' => 6156, 'name' => 'Customer Demographics and Geographic Segmentation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1453, 'topic_id' => 6156, 'name' => 'Buying Behavior and Targeting', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 93 - Topic 6157 (Growth Strategies)
            ['id' => 1454, 'topic_id' => 6157, 'name' => 'Internal Expansion', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1455, 'topic_id' => 6157, 'name' => 'External Growth (Franchising, Joint Ventures, Mergers, Acquisitions)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 93 - Topic 6158 (Managing Transitions)
            ['id' => 1456, 'topic_id' => 6158, 'name' => 'Leadership Transitions and Scaling Operations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1457, 'topic_id' => 6158, 'name' => 'Exit Strategies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 94 - Topic 6159 (Business Ethics)
            ['id' => 1458, 'topic_id' => 6159, 'name' => 'Moral Principles, Transparency, and Fairness', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 94 - Topic 6160 (Corporate Social Responsibility)
            ['id' => 1459, 'topic_id' => 6160, 'name' => 'Stakeholder Theory and Triple Bottom Line', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1460, 'topic_id' => 6160, 'name' => 'Community Contribution and Social Impact', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
