<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EconTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 63 (Basics of Economics)
            ['id' => 6065, 'topic_name' => 'Definition of Economics', 'chapter_id' => 63, 'course_id' => 17, 'description' => 'Wealth, scarcity, and welfare definitions of economics.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6066, 'topic_name' => 'Rationales of Economics', 'chapter_id' => 63, 'course_id' => 17, 'description' => 'Unlimited wants vs scarce resources.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6067, 'topic_name' => 'Scope and Method of Analysis', 'chapter_id' => 63, 'course_id' => 17, 'description' => 'Microeconomics vs macroeconomics; positive vs normative; inductive vs deductive reasoning.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6068, 'topic_name' => 'Scarcity, Choice, and Opportunity Cost', 'chapter_id' => 63, 'course_id' => 17, 'description' => 'Production Possibilities Frontier and shifts in PPF.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6069, 'topic_name' => 'Basic Economic Questions', 'chapter_id' => 63, 'course_id' => 17, 'description' => 'What, how, and for whom to produce.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6070, 'topic_name' => 'Economic Systems', 'chapter_id' => 63, 'course_id' => 17, 'description' => 'Capitalist, command (socialist), and mixed economies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6071, 'topic_name' => 'Decision Making Units and Circular Flow Model', 'chapter_id' => 63, 'course_id' => 17, 'description' => 'Households, firms, and government interactions in market flows.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 64 (Theory of Demand and Supply)
            ['id' => 6072, 'topic_name' => 'Theory of Demand', 'chapter_id' => 64, 'course_id' => 17, 'description' => 'Law of demand, demand schedule, demand curve, determinants, shifts vs movements.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6073, 'topic_name' => 'Theory of Supply', 'chapter_id' => 64, 'course_id' => 17, 'description' => 'Law of supply, supply schedule, supply curve, and determinants of supply.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6074, 'topic_name' => 'Market Equilibrium', 'chapter_id' => 64, 'course_id' => 17, 'description' => 'Excess demand, excess supply, equilibrium price and quantity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6075, 'topic_name' => 'Elasticity of Demand and Supply', 'chapter_id' => 64, 'course_id' => 17, 'description' => 'Price, income, cross-price elasticity; price elasticity of supply; measurement methods.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 65 (Theory of Consumer Behavior)
            ['id' => 6076, 'topic_name' => 'Consumer Preference and Choice', 'chapter_id' => 65, 'course_id' => 17, 'description' => 'Basic assumptions of consumer preferences.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6077, 'topic_name' => 'Cardinal Utility Theory', 'chapter_id' => 65, 'course_id' => 17, 'description' => 'Total utility, marginal utility, law of diminishing marginal utility, consumer equilibrium.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6078, 'topic_name' => 'Ordinal Utility Theory', 'chapter_id' => 65, 'course_id' => 17, 'description' => 'Indifference curves, budget line, and consumer equilibrium.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 66 (Theory of Production and Cost)
            ['id' => 6079, 'topic_name' => 'Theory of Production', 'chapter_id' => 66, 'course_id' => 17, 'description' => 'Production function, TP, MP, AP, law of variable proportions, isoquants and isocost lines.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6080, 'topic_name' => 'Theory of Costs', 'chapter_id' => 66, 'course_id' => 17, 'description' => 'Short-run and long-run costs, per-unit costs, economies and diseconomies of scale.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 67 (Market Structure)
            ['id' => 6081, 'topic_name' => 'Perfect Competition', 'chapter_id' => 67, 'course_id' => 17, 'description' => 'Characteristics, short-run equilibrium, and profit maximization.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6082, 'topic_name' => 'Monopoly', 'chapter_id' => 67, 'course_id' => 17, 'description' => 'Sources of monopoly, features, and price discrimination.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6083, 'topic_name' => 'Monopolistic Competition', 'chapter_id' => 67, 'course_id' => 17, 'description' => 'Product differentiation, features, and equilibrium configurations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6084, 'topic_name' => 'Oligopoly', 'chapter_id' => 67, 'course_id' => 17, 'description' => 'Interdependence, strategic behavior, and market features.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 68 (Fundamental Concepts of Macroeconomics)
            ['id' => 6085, 'topic_name' => 'Macroeconomic Goals and Problems', 'chapter_id' => 68, 'course_id' => 17, 'description' => 'Economic growth, unemployment, inflation, and trade balances.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6086, 'topic_name' => 'National Income Accounting', 'chapter_id' => 68, 'course_id' => 17, 'description' => 'GDP vs GNP, product/expenditure/income methods, nominal vs real GDP, GDP deflator.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6087, 'topic_name' => 'Macroeconomic Problems', 'chapter_id' => 68, 'course_id' => 17, 'description' => 'Unemployment (frictional, structural, cyclical); inflation (demand-pull, cost-push); inflation measurement.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
