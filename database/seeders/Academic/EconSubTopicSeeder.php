<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EconSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 63 - Topic 6065 (Definition of Economics)
            ['id' => 1259, 'topic_id' => 6065, 'name' => 'Wealth, Scarcity, and Welfare Definitions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 63 - Topic 6066 (Rationales of Economics)
            ['id' => 1260, 'topic_id' => 6066, 'name' => 'Unlimited Wants vs Scarce Resources', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 63 - Topic 6067 (Scope and Method of Analysis)
            ['id' => 1261, 'topic_id' => 6067, 'name' => 'Microeconomics vs Macroeconomics', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1262, 'topic_id' => 6067, 'name' => 'Positive vs Normative Economics', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1263, 'topic_id' => 6067, 'name' => 'Inductive vs Deductive Reasoning', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 63 - Topic 6068 (Scarcity, Choice, and Opportunity Cost)
            ['id' => 1264, 'topic_id' => 6068, 'name' => 'Production Possibilities Frontier (PPF)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1265, 'topic_id' => 6068, 'name' => 'Shifts in PPF', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 63 - Topic 6069 (Basic Economic Questions)
            ['id' => 1266, 'topic_id' => 6069, 'name' => 'What to Produce', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1267, 'topic_id' => 6069, 'name' => 'How to Produce', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1268, 'topic_id' => 6069, 'name' => 'For Whom to Produce', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 63 - Topic 6070 (Economic Systems)
            ['id' => 1269, 'topic_id' => 6070, 'name' => 'Capitalist Economy', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1270, 'topic_id' => 6070, 'name' => 'Command (Socialist) Economy', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1271, 'topic_id' => 6070, 'name' => 'Mixed Economy', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 63 - Topic 6071 (Decision Making Units and Circular Flow Model)
            ['id' => 1272, 'topic_id' => 6071, 'name' => 'Households, Firms, and Government Interactions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 64 - Topic 6072 (Theory of Demand)
            ['id' => 1273, 'topic_id' => 6072, 'name' => 'Law of Demand and Demand Fundamentals', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1274, 'topic_id' => 6072, 'name' => 'Shifts vs Movements Along Demand Curve', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 64 - Topic 6073 (Theory of Supply)
            ['id' => 1275, 'topic_id' => 6073, 'name' => 'Law of Supply and Supply Fundamentals', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 64 - Topic 6074 (Market Equilibrium)
            ['id' => 1276, 'topic_id' => 6074, 'name' => 'Excess Demand (Shortage)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1277, 'topic_id' => 6074, 'name' => 'Excess Supply (Surplus)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1278, 'topic_id' => 6074, 'name' => 'Equilibrium Price and Quantity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 64 - Topic 6075 (Elasticity of Demand and Supply)
            ['id' => 1279, 'topic_id' => 6075, 'name' => 'Price, Income, and Cross-Price Elasticity of Demand', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1280, 'topic_id' => 6075, 'name' => 'Price Elasticity of Supply and Measurement Methods', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 65 - Topic 6076 (Consumer Preference and Choice)
            ['id' => 1281, 'topic_id' => 6076, 'name' => 'Basic Assumptions of Consumer Preferences', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 65 - Topic 6077 (Cardinal Utility Theory)
            ['id' => 1282, 'topic_id' => 6077, 'name' => 'Total Utility and Marginal Utility', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1283, 'topic_id' => 6077, 'name' => 'Law of Diminishing Marginal Utility', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1284, 'topic_id' => 6077, 'name' => 'Consumer Equilibrium in Cardinal Utility', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 65 - Topic 6078 (Ordinal Utility Theory)
            ['id' => 1285, 'topic_id' => 6078, 'name' => 'Indifference Curves (Properties and Shapes)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1286, 'topic_id' => 6078, 'name' => 'Budget Line (Shifts and Rotations)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1287, 'topic_id' => 6078, 'name' => 'Consumer Equilibrium Using Indifference Curves', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 66 - Topic 6079 (Theory of Production)
            ['id' => 1288, 'topic_id' => 6079, 'name' => 'Production Function: Short-Run vs Long-Run', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1289, 'topic_id' => 6079, 'name' => 'Total, Marginal, and Average Product', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1290, 'topic_id' => 6079, 'name' => 'Law of Variable Proportions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1291, 'topic_id' => 6079, 'name' => 'Isoquants and Isocost Lines', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 66 - Topic 6080 (Theory of Costs)
            ['id' => 1292, 'topic_id' => 6080, 'name' => 'Short-Run Costs (TC, FC, VC) and Per-Unit Costs (ATC, AFC, AVC, MC)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1293, 'topic_id' => 6080, 'name' => 'Long-Run Costs', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1294, 'topic_id' => 6080, 'name' => 'Economies and Diseconomies of Scale', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 67 - Topic 6081 (Perfect Competition)
            ['id' => 1295, 'topic_id' => 6081, 'name' => 'Characteristics of Perfect Competition', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1296, 'topic_id' => 6081, 'name' => 'Short-Run Equilibrium and Profit Maximization', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 67 - Topic 6082 (Monopoly)
            ['id' => 1297, 'topic_id' => 6082, 'name' => 'Sources of Monopoly, Features, and Price Discrimination', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 67 - Topic 6083 (Monopolistic Competition)
            ['id' => 1298, 'topic_id' => 6083, 'name' => 'Product Differentiation and Equilibrium Configurations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 67 - Topic 6084 (Oligopoly)
            ['id' => 1299, 'topic_id' => 6084, 'name' => 'Interdependence, Strategic Behavior, and Market Features', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 68 - Topic 6085 (Macroeconomic Goals and Problems)
            ['id' => 1300, 'topic_id' => 6085, 'name' => 'Economic Growth', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1301, 'topic_id' => 6085, 'name' => 'Unemployment', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1302, 'topic_id' => 6085, 'name' => 'Inflation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1303, 'topic_id' => 6085, 'name' => 'Trade Balances', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 68 - Topic 6086 (National Income Accounting)
            ['id' => 1304, 'topic_id' => 6086, 'name' => 'GDP vs GNP', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1305, 'topic_id' => 6086, 'name' => 'Product, Expenditure, and Income Approaches', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1306, 'topic_id' => 6086, 'name' => 'Nominal vs Real GDP and GDP Deflator', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 68 - Topic 6087 (Macroeconomic Problems)
            ['id' => 1307, 'topic_id' => 6087, 'name' => 'Frictional, Structural, and Cyclical Unemployment', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1308, 'topic_id' => 6087, 'name' => 'Demand-Pull and Cost-Push Inflation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1309, 'topic_id' => 6087, 'name' => 'Inflation Measurement', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
