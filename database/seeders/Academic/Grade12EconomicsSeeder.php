<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12EconomicsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Grade 12 Economics curriculum...');

        // Find the Economics course (G12-SS-ECON)
        $course = DB::table('courses')->where('code', 'G12-SS-ECON')->first();
        if (!$course) {
            $this->command->error('Economics course (G12-SS-ECON) not found. Run PrimaryLevelSeeder first.');
            return;
        }
        $this->command->info("Found Economics course: {$course->name} (id: {$course->id})");

        // Clean up any existing Economics curriculum data for this course
        $existingChapters = DB::table('chapters')->where('course_id', $course->id)->pluck('id');
        if ($existingChapters->isNotEmpty()) {
            $existingTopics = DB::table('topics')->whereIn('chapter_id', $existingChapters)->pluck('id');
            if ($existingTopics->isNotEmpty()) {
                DB::table('sub_topics')->whereIn('topic_id', $existingTopics)->delete();
                $this->command->info("  Cleaned " . $existingTopics->count() . " existing subtopics");
            }
            DB::table('topics')->whereIn('chapter_id', $existingChapters)->delete();
            $this->command->info("  Cleaned " . $existingChapters->count() . " existing chapters and topics");
        }

        $units = $this->getCurriculumData();
        $totalTopics = 0;
        $totalSubtopics = 0;

        foreach ($units as $unitIndex => $unit) {
            $chapterId = DB::table('chapters')->insertGetId([
                'course_id'   => $course->id,
                'title'       => $unit['title'],
                'name'        => $unit['title'],
                'description' => $unit['description'],
                'sort_order'  => $unitIndex + 1,
                'order_index' => $unitIndex + 1,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
            $this->command->info("  Chapter " . ($unitIndex + 1) . ": {$unit['title']} (id: {$chapterId})");

            foreach ($unit['topics'] as $topicData) {
                $topicId = DB::table('topics')->insertGetId([
                    'chapter_id'   => $chapterId,
                    'topic_name'   => $topicData['name'],
                    'description'  => $topicData['description'],
                    'is_active'    => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
                $totalTopics++;

                if (!empty($topicData['subtopics'])) {
                    foreach ($topicData['subtopics'] as $subIndex => $subtopic) {
                        DB::table('sub_topics')->insertGetId([
                            'topic_id'    => $topicId,
                            'title'       => $subtopic['name'],
                            'name'        => $subtopic['name'],
                            'content'     => $subtopic['content'],
                            'sort_order'  => $subIndex + 1,
                            'is_active'   => true,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                        $totalSubtopics++;
                    }
                    $this->command->info("    Topic: {$topicData['name']} (" . count($topicData['subtopics']) . " subtopics)");
                } else {
                    $this->command->info("    Topic: {$topicData['name']}");
                }
            }
        }

        $this->command->info("Grade 12 Economics seeded: {$totalTopics} topics, {$totalSubtopics} subtopics.");
    }

    private function getCurriculumData(): array
    {
        return [
            // ═══════════════════════════════════════════
            // UNIT 1: Main Sectors of the Ethiopian Economy
            // ═══════════════════════════════════════════
            [
                'title' => 'Unit 1: Main Sectors of the Ethiopian Economy',
                'description' => 'Ethiopia\'s resource base, economic structure, GDP composition, and historical development strategies.',
                'topics' => [
                    [
                        'name' => '1.1 An Overview of the Resource Base of Ethiopia',
                        'description' => 'Human and natural resources that form the foundation of the Ethiopian economy.',
                        'subtopics' => [
                            ['name' => '1.1.1 Human Resources (Labor Force and Population Dynamics)', 'content' => 'Size, composition, education level, and growth trends of Ethiopia\'s labor force and their implications for economic productivity.'],
                            ['name' => '1.1.2 Natural Resources (Land, Water, Minerals, and Forest Cover)', 'content' => 'Assessment of Ethiopia\'s renewable and non-renewable natural resources including arable land, rivers and lakes, mineral deposits, and remaining forest coverage.'],
                        ],
                    ],
                    [
                        'name' => '1.2 The Structure and Performance of the Ethiopian Economy',
                        'description' => 'How the economy is organized and its growth trajectory.',
                        'subtopics' => [
                            ['name' => '1.2.1 Growth Trends of Gross Domestic Product (GDP)', 'content' => 'Historical and current GDP growth rates, real vs. nominal GDP, and per-capita income trends in Ethiopia.'],
                            ['name' => '1.2.2 Sectoral Contribution to GDP (Agriculture, Industry, Service)', 'content' => 'The shifting shares of agriculture, industry, and services in total GDP and employment over time.'],
                        ],
                    ],
                    [
                        'name' => '1.3 Historical Review of Development Objectives and Strategies',
                        'description' => 'How Ethiopia\'s development approach has evolved across different political regimes.',
                        'subtopics' => [
                            ['name' => '1.3.1 Imperial Era Agriculture-Led Development', 'content' => 'The Haile Selassie regime\'s focus on agricultural modernization, export crop promotion, and limited industrialization.'],
                            ['name' => '1.3.2 The Derg Regime\'s Central Planning Strategy', 'content' => 'Command economy model under the Derg including nationalization, collectivization, and the 10-Year Development Plan.'],
                            ['name' => '1.3.3 Post-1991 Agricultural Development Led Industrialization (ADLI)', 'content' => 'The EPRDF\'s strategy of boosting agricultural productivity to generate surplus for industrial growth.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════
            // UNIT 2: The Agricultural Sector
            // ═══════════════════════════════════════════
            [
                'title' => 'Unit 2: The Agricultural Sector in the Ethiopian Economy',
                'description' => 'The role, farming systems, policies, performance, and challenges of agriculture in Ethiopia.',
                'topics' => [
                    [
                        'name' => '2.1 Role and Importance of Agriculture',
                        'description' => 'Why agriculture is the backbone of the Ethiopian economy.',
                        'subtopics' => [
                            ['name' => '2.1.1 Contribution to Food Supply and Employment', 'content' => 'How agriculture provides food for the population and livelihoods for the majority of the labor force.'],
                            ['name' => '2.1.2 Source of Raw Materials and Foreign Exchange Earnings', 'content' => 'Agricultural products as inputs for industry and as major export commodities generating foreign currency.'],
                        ],
                    ],
                    [
                        'name' => '2.2 Farming Systems and Land Tenure Structure',
                        'description' => 'How farming is organized and how land ownership has evolved.',
                        'subtopics' => [
                            ['name' => '2.2.1 Smallholder Peasant Farming vs. Commercial Agriculture', 'content' => 'Characteristics, scale, and output differences between subsistence smallholder farming and emerging commercial agricultural enterprises.'],
                            ['name' => '2.2.2 Historical Land Tenure Changes (Pre-1975, Post-1975, and Current Ownership Laws)', 'content' => 'Evolution from feudal land ownership to Derg nationalization to the current constitutional state ownership with use rights.'],
                        ],
                    ],
                    [
                        'name' => '2.3 Agricultural Policies and Development Strategies',
                        'description' => 'Government interventions aimed at transforming the agricultural sector.',
                        'subtopics' => [
                            ['name' => '2.3.1 Uni-modal (Peasant-Focused) vs. Bi-modal Development Strategies', 'content' => 'Debate between focusing exclusively on smallholders versus promoting both smallholder and large-scale commercial farming.'],
                            ['name' => '2.3.2 Inputs Supply Management (Fertilizer, Improved Seeds, Extension Services)', 'content' => 'Government programs for distributing agricultural inputs and the role of the agricultural extension system.'],
                        ],
                    ],
                    [
                        'name' => '2.4 Performance, Problems, and Prospects of the Sector',
                        'description' => 'Challenges facing Ethiopian agriculture and pathways to improvement.',
                        'subtopics' => [
                            ['name' => '2.4.1 Production and Productivity Bottlenecks', 'content' => 'Low yields, land degradation, fragmented holdings, lack of irrigation, and limited market access constraining agricultural output.'],
                            ['name' => '2.4.2 Vulnerability to Climate Change and Drought', 'content' => 'How rainfall variability, recurrent drought, and climate change threaten agricultural production and food security.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════
            // UNIT 3: The Industrial Sector
            // ═══════════════════════════════════════════
            [
                'title' => 'Unit 3: The Industrial Sector in Ethiopia',
                'description' => 'Definition, strategies, performance, and challenges of industry and manufacturing.',
                'topics' => [
                    [
                        'name' => '3.1 Definition, Role, and Classification of the Industrial Sector',
                        'description' => 'Understanding what constitutes the industrial sector and its importance.',
                        'subtopics' => [
                            ['name' => '3.1.1 Micro, Small, Medium, and Large-Scale Industries', 'content' => 'Classification of industries by size, investment, employment, and output, and their respective roles in Ethiopia.'],
                            ['name' => '3.1.2 The Linkage Between Agriculture and Industry', 'content' => 'How agriculture supplies raw materials to industry and how industrial output supports agricultural modernization.'],
                        ],
                    ],
                    [
                        'name' => '3.2 Industrial Development Strategies in Historical Perspective',
                        'description' => 'How Ethiopia has approached industrial growth over time.',
                        'subtopics' => [
                            ['name' => '3.2.1 Import Substitution Industrialization (ISI) in Early Eras', 'content' => 'The strategy of replacing imported goods with domestic production and its outcomes in Ethiopia.'],
                            ['name' => '3.2.2 Export-Led Industrialization Frameworks', 'content' => 'Shifting toward producing goods for international markets, industrial parks, and integration into global value chains.'],
                        ],
                    ],
                    [
                        'name' => '3.3 Performance and Challenges of the Manufacturing Sector',
                        'description' => 'Current state, constraints, and policy interventions in manufacturing.',
                        'subtopics' => [
                            ['name' => '3.3.1 Technological Constraints and Shortage of Foreign Currency', 'content' => 'Limited access to modern technology, foreign exchange scarcity, and their effects on industrial productivity and competitiveness.'],
                            ['name' => '3.3.2 Industrial Parks Development and Investment Incentives', 'content' => 'Government-built industrial parks (Hawassa, Bole Lemi, Kilinto), tax incentives, and efforts to attract foreign manufacturers.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════
            // UNIT 4: The Service Sector
            // ═══════════════════════════════════════════
            [
                'title' => 'Unit 4: The Service Sector in Ethiopia',
                'description' => 'Overview, education, health, transport, communication, and tourism in the service economy.',
                'topics' => [
                    [
                        'name' => '4.1 Overview of the Service Sector',
                        'description' => 'The scope, scale, and significance of services in Ethiopia.',
                        'subtopics' => [
                            ['name' => '4.1.1 Definition, Scope, and Evolution of Services in Ethiopia', 'content' => 'How the service sector encompasses trade, finance, education, health, transport, tourism, and government services.'],
                            ['name' => '4.1.2 Contribution to Employment and GDP Expansion', 'content' => 'The growing share of services in GDP and employment, overtaking agriculture in economic contribution.'],
                        ],
                    ],
                    [
                        'name' => '4.2 Education and Health Sub-Sectors',
                        'description' => 'Social services and their development.',
                        'subtopics' => [
                            ['name' => '4.2.1 Expansion of Primary, Secondary, and Higher Education', 'content' => 'Growth in school enrollment, construction of schools, and expansion of universities across Ethiopia.'],
                            ['name' => '4.2.2 Health Service Coverage and Infrastructure Milestones', 'content' => 'Expansion of health posts, hospitals, and community health programs and their impact on public health indicators.'],
                        ],
                    ],
                    [
                        'name' => '4.3 Transport and Communication Networks',
                        'description' => 'Infrastructure connecting Ethiopia internally and externally.',
                        'subtopics' => [
                            ['name' => '4.3.1 Road Infrastructure, Railway, and Air Transport (Ethiopian Airlines)', 'content' => 'Development of the road network, the Addis Ababa-Djibouti railway, and the global success of Ethiopian Airlines.'],
                            ['name' => '4.3.2 Telecommunications Expansion and Digital Economy Growth', 'content' => 'Growth of mobile phone penetration, internet access, mobile banking, and the emerging digital economy.'],
                        ],
                    ],
                    [
                        'name' => '4.4 Tourism and Hotel Industries',
                        'description' => 'Ethiopia\'s tourism potential and challenges.',
                        'subtopics' => [
                            ['name' => '4.4.1 Major Heritage Sites and Tourism Potential', 'content' => 'Lalibela, Axum, Gondar, Harar, the Omo Valley, and Ethiopia\'s UNESCO World Heritage Sites.'],
                            ['name' => '4.4.2 Structural Challenges in Hospitality', 'content' => 'Limited hotel infrastructure, safety concerns, visa policies, and underdeveloped tourism marketing.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════
            // UNIT 5: Trade in the Ethiopian Economy
            // ═══════════════════════════════════════════
            [
                'title' => 'Unit 5: Trade in the Ethiopian Economy',
                'description' => 'Domestic trade, foreign trade, balance of payments, and trade policies.',
                'topics' => [
                    [
                        'name' => '5.1 Domestic Trade',
                        'description' => 'The internal exchange of goods and services within Ethiopia.',
                        'subtopics' => [
                            ['name' => '5.1.1 Marketing Channels, Distribution Networks, and Local Markets', 'content' => 'How goods move from producers to consumers through wholesalers, retailers, and traditional market systems.'],
                            ['name' => '5.1.2 Internal Trade Regulation and Pricing Pressures', 'content' => 'Government price controls, commodity exchanges, and challenges of inflation on domestic trade.'],
                        ],
                    ],
                    [
                        'name' => '5.2 Foreign Trade',
                        'description' => 'Ethiopia\'s international trade patterns and partners.',
                        'subtopics' => [
                            ['name' => '5.2.1 Structure of Exports (Coffee, Oilseeds, Chat, Gold, Flowers)', 'content' => 'Major export commodities, their share of total export earnings, and diversification efforts.'],
                            ['name' => '5.2.2 Structure of Imports (Capital Goods, Petroleum, Consumer Goods)', 'content' => 'Categories of imports, their purpose, and the growing import bill.'],
                            ['name' => '5.2.3 Geographical Direction of Ethiopian Foreign Trade', 'content' => 'Major trading partners by region: China, USA, EU, Middle East, and neighboring countries.'],
                        ],
                    ],
                    [
                        'name' => '5.3 Balance of Payments (BOP)',
                        'description' => 'Tracking Ethiopia\'s financial transactions with the rest of the world.',
                        'subtopics' => [
                            ['name' => '5.3.1 Components of BOP (Current Account, Capital Account, Financial Account)', 'content' => 'Understanding the three main accounts of the balance of payments and what each records.'],
                            ['name' => '5.3.2 Analyzing the Persistent Trade Deficit', 'content' => 'Why Ethiopia consistently imports more than it exports, the financing mechanisms, and economic implications.'],
                        ],
                    ],
                    [
                        'name' => '5.4 Trade Policies and Reforms',
                        'description' => 'Government policies shaping trade patterns.',
                        'subtopics' => [
                            ['name' => '5.4.1 Tariff and Non-Tariff Barriers', 'content' => 'Import duties, quotas, licensing requirements, and other barriers to trade and their economic effects.'],
                            ['name' => '5.4.2 Ethiopia\'s Accession Process to the World Trade Organization (WTO)', 'content' => 'The ongoing negotiations, commitments required, and potential benefits and risks of WTO membership.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════
            // UNIT 6: Fiscal Policy and Public Finance
            // ═══════════════════════════════════════════
            [
                'title' => 'Unit 6: Fiscal Policy and Public Finance in Ethiopia',
                'description' => 'Government revenue, expenditure, budgeting, and fiscal policy.',
                'topics' => [
                    [
                        'name' => '6.1 Concepts of Public Finance',
                        'description' => 'Why governments manage money and what functions public finance serves.',
                        'subtopics' => [
                            ['name' => '6.1.1 Roles and Functions of the Government in the Economy', 'content' => 'Why government intervention is necessary: market failure, public goods, externalities, and equity concerns.'],
                            ['name' => '6.1.2 Allocation, Distribution, and Stabilization Functions', 'content' => 'How fiscal policy allocates resources, redistributes income, and stabilizes the macroeconomy.'],
                        ],
                    ],
                    [
                        'name' => '6.2 Structure of Government Revenue',
                        'description' => 'Sources of income for the Ethiopian government.',
                        'subtopics' => [
                            ['name' => '6.2.1 Tax Revenue (Direct Taxes vs. Indirect Taxes, Customs Duties)', 'content' => 'Income tax, sales tax (VAT), excise duties, and customs revenue as major government income sources.'],
                            ['name' => '6.2.2 Non-Tax Revenue (Administrative Fees, Government Investments, Grants)', 'content' => 'Revenue from government enterprises, user fees, licensing, and foreign aid grants.'],
                        ],
                    ],
                    [
                        'name' => '6.3 Structure of Government Expenditure',
                        'description' => 'How the Ethiopian government spends its revenue.',
                        'subtopics' => [
                            ['name' => '6.3.1 Recurrent Expenditure (Salaries, Operational Costs)', 'content' => 'Day-to-day spending on public sector wages, goods and services, debt servicing, and subsidies.'],
                            ['name' => '6.3.2 Capital Expenditure (Development Projects, Infrastructure Investment)', 'content' => 'Spending on roads, dams, railways, schools, hospitals, and other long-term development assets.'],
                        ],
                    ],
                    [
                        'name' => '6.4 The National Budget and Fiscal Policy',
                        'description' => 'How budgets are planned and executed.',
                        'subtopics' => [
                            ['name' => '6.4.1 Budget Cycle (Preparation, Approval, Allocation, and Auditing)', 'content' => 'The annual process from ministry proposals through parliamentary approval to execution and audit.'],
                            ['name' => '6.4.2 Deficit Financing and Public Debt Issues', 'content' => 'How the government finances budget deficits through domestic and external borrowing and the implications of rising public debt.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════
            // UNIT 7: Monetary Policy and Financial Sector
            // ═══════════════════════════════════════════
            [
                'title' => 'Unit 7: Monetary Policy and Financial Sector in Ethiopia',
                'description' => 'Money, banking, monetary policy, and financial sector reforms.',
                'topics' => [
                    [
                        'name' => '7.1 Money and the Banking System',
                        'description' => 'The role of money and the structure of the banking system.',
                        'subtopics' => [
                            ['name' => '7.1.1 Definition and Functions of Money in the Local Context', 'content' => 'Money as medium of exchange, store of value, unit of account, and standard of deferred payment in Ethiopia.'],
                            ['name' => '7.1.2 Evolution of Banking (The National Bank of Ethiopia and Commercial Banks)', 'content' => 'History of banking from the Imperial era through nationalization to the current system with NBE as central bank.'],
                        ],
                    ],
                    [
                        'name' => '7.2 Monetary Policy Framework',
                        'description' => 'How the central bank manages the money supply and economy.',
                        'subtopics' => [
                            ['name' => '7.2.1 Instruments of Monetary Policy (Reserve Requirements, Interest Rates, Open Market Operations)', 'content' => 'Tools used by the National Bank of Ethiopia to control money supply, credit, and inflation.'],
                            ['name' => '7.2.2 Managing Inflation and Exchange Rates', 'content' => 'Strategies for controlling price increases and managing the Ethiopian Birr exchange rate.'],
                        ],
                    ],
                    [
                        'name' => '7.3 Financial Sector Reforms and Performance',
                        'description' => 'Changes and growth in Ethiopia\'s financial system.',
                        'subtopics' => [
                            ['name' => '7.3.1 Expansion of Private Banks and Insurance Companies', 'content' => 'The entry of private banks and insurers into the market and their contribution to financial deepening.'],
                            ['name' => '7.3.2 Microfinance Institutions (MFIs) and Financial Inclusion', 'content' => 'The role of microfinance in providing credit and savings services to rural and low-income populations.'],
                        ],
                    ],
                ],
            ],

            // ═══════════════════════════════════════════
            // UNIT 8: The Economic Reform Program
            // ═══════════════════════════════════════════
            [
                'title' => 'Unit 8: The Economic Reform Program in Ethiopia',
                'description' => 'Rationale, key pillars, and prospects of Ethiopia\'s recent economic reforms.',
                'topics' => [
                    [
                        'name' => '8.1 Rationale for Economic Reforms',
                        'description' => 'Why Ethiopia undertook major economic reforms.',
                        'subtopics' => [
                            ['name' => '8.1.1 Structural Maladjustments and Macroeconomic Imbalances', 'content' => 'Foreign exchange shortages, high inflation, fiscal deficits, debt accumulation, and state-dominated economy as reform drivers.'],
                        ],
                    ],
                    [
                        'name' => '8.2 Key Pillars of Recent Economic Reform Frameworks',
                        'description' => 'The main components of Ethiopia\'s reform agenda.',
                        'subtopics' => [
                            ['name' => '8.2.1 Homegrown Economic Reform Agendas', 'content' => 'The 2019 Homegrown Economic Reform Plan and its three-year and ten-year horizons for macroeconomic stability.'],
                            ['name' => '8.2.2 Privatization, Liberalization, and Promoting Private Sector Participation', 'content' => 'Selling state-owned enterprises, opening previously restricted sectors to private investment, and deregulation.'],
                        ],
                    ],
                    [
                        'name' => '8.3 Investment Climate and Future Prospects',
                        'description' => 'The environment for investment and Ethiopia\'s economic outlook.',
                        'subtopics' => [
                            ['name' => '8.3.1 Ease of Doing Business and Capital Market Developments', 'content' => 'Reforms to improve the business environment, the establishment of the Ethiopian Securities Exchange, and capital market regulation.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
