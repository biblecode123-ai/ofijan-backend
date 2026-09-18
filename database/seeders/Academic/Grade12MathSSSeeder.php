<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12MathSSSeeder extends Seeder
{
    use SharedMathUnits;

    public function run(): void
    {
        $this->command->info('Seeding Grade 12 Mathematics (Social Science) curriculum...');

        $course = DB::table('courses')->where('code', 'G12-SS-MATH')->first();
        if (!$course) {
            $this->command->error('Math SS course (G12-SS-MATH) not found. Run PrimaryLevelSeeder first.');
            return;
        }
        $this->command->info("Found course: {$course->name} (id: {$course->id})");

        $this->cleanup($course->id);

        $units = array_merge($this->getSharedUnits1to5(), $this->getSSOnlyUnits());
        $this->seedUnits($course->id, $units);
    }

    private function getSSOnlyUnits(): array
    {
        return [
            [
                'title' => 'Unit 8: Further on Statistics',
                'description' => 'Sampling, data representation, graphs, measures of central tendency and variability.',
                'topics' => [
                    [
                        'name' => '8.1 Sampling Techniques',
                        'description' => 'Methods of selecting representative samples from populations.',
                        'subtopics' => [
                            ['name' => '8.1.1 Simple Random, Systematic, Stratified, and Cluster Sampling', 'content' => 'Four major probability sampling methods: random selection, fixed intervals, subgroup proportionality, and group-based selection.'],
                        ],
                    ],
                    [
                        'name' => '8.2 Representation of Data',
                        'description' => 'Organizing raw data into meaningful formats.',
                        'subtopics' => [
                            ['name' => '8.2.1 Grouped Frequency Distributions', 'content' => 'Organizing raw data into class intervals, frequency tables, class width, and frequency density.'],
                        ],
                    ],
                    [
                        'name' => '8.3 Construction and Interpretation of Graphs',
                        'description' => 'Visual representation of statistical data.',
                        'subtopics' => [
                            ['name' => '8.3.1 Histograms, Frequency Polygons, and Cumulative Frequency Curves (Ogives)', 'content' => 'Constructing and interpreting histograms for continuous data, frequency polygons, and cumulative frequency ogives.'],
                        ],
                    ],
                    [
                        'name' => '8.4 Measures of Central Tendency and Measures of Variability',
                        'description' => 'Numerical summaries of data.',
                        'subtopics' => [
                            ['name' => '8.4.1 Mean, Median, and Mode for Grouped Data', 'content' => 'Calculating weighted mean, median from cumulative frequency, and modal class from grouped frequency tables.'],
                            ['name' => '8.4.2 Variance and Standard Deviation for Grouped Data', 'content' => 'Computing variance and standard deviation using class midpoints and frequencies.'],
                        ],
                    ],
                    [
                        'name' => '8.5 Analysis of Frequency Distributions',
                        'description' => 'Comparing distributions and understanding variability.',
                        'subtopics' => [
                            ['name' => 'Comparing Frequency Distributions', 'content' => 'Using measures of spread and shape to compare two or more data sets; skewed and symmetric distributions.'],
                        ],
                    ],
                    [
                        'name' => '8.6 Use of Cumulative Frequency Curves',
                        'description' => 'Extracting information from ogives.',
                        'subtopics' => [
                            ['name' => 'Finding Medians, Quartiles, and Percentiles from Ogives', 'content' => 'Reading cumulative frequency curves to determine the median, lower and upper quartiles, and any percentile.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 9: Mathematical Applications for Business and Consumers',
                'description' => 'Practical mathematics for purchasing, pricing, real estate, and wages.',
                'topics' => [
                    [
                        'name' => '9.1 Applications to Purchasing',
                        'description' => 'Calculating costs in business transactions.',
                        'subtopics' => [
                            ['name' => '9.1.1 Invoices, Trade Discounts, and Cash Discounts', 'content' => 'Reading invoices, computing single and chain trade discounts, and evaluating cash discounts for early payment.'],
                        ],
                    ],
                    [
                        'name' => '9.2 Percent Increase and Percent Decrease',
                        'description' => 'Markup, markdown, and profit calculations.',
                        'subtopics' => [
                            ['name' => '9.2.1 Markup, Markdown, and Net Profit Calculations', 'content' => 'Computing selling price from cost and markup percentage, markdown reductions, and net profit/loss.'],
                        ],
                    ],
                    [
                        'name' => '9.3 Real Estate Expenses',
                        'description' => 'Costs associated with property ownership.',
                        'subtopics' => [
                            ['name' => '9.3.1 Property Taxes, Insurance, and Mortgage Interest', 'content' => 'Calculating annual property taxes, insurance premiums, monthly mortgage payments using amortization formulas.'],
                        ],
                    ],
                    [
                        'name' => '9.4 Wages',
                        'description' => 'Computing employee earnings.',
                        'subtopics' => [
                            ['name' => '9.4.1 Gross Earnings, Deductions, and Net Pay Computation', 'content' => 'Calculating regular pay, overtime pay, payroll deductions (tax, insurance), and net take-home pay.'],
                        ],
                    ],
                ],
            ],
        ];
    }

    private function cleanup(int $courseId): void
    {
        $existingChapters = DB::table('chapters')->where('course_id', $courseId)->pluck('id');
        if ($existingChapters->isNotEmpty()) {
            $existingTopics = DB::table('topics')->whereIn('chapter_id', $existingChapters)->pluck('id');
            if ($existingTopics->isNotEmpty()) {
                DB::table('sub_topics')->whereIn('topic_id', $existingTopics)->delete();
                $this->command->info("  Cleaned " . $existingTopics->count() . " existing subtopics");
            }
            DB::table('topics')->whereIn('chapter_id', $existingChapters)->delete();
            $this->command->info("  Cleaned " . $existingChapters->count() . " existing chapters and topics");
        }
    }

    private function seedUnits(int $courseId, array $units): void
    {
        $totalTopics = 0;
        $totalSubtopics = 0;

        foreach ($units as $unitIndex => $unit) {
            $chapterId = DB::table('chapters')->insertGetId([
                'course_id'   => $courseId,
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

        $this->command->info("Grade 12 Math (SS) seeded: {$totalTopics} topics, {$totalSubtopics} subtopics.");
    }
}
