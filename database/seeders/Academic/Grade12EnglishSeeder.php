<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12EnglishSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Grade 12 English curriculum...');

        $codes = ['G12-NS-ENG', 'G12-SS-ENG'];
        foreach ($codes as $code) {
            $course = DB::table('courses')->where('code', $code)->first();
            if (!$course) {
                $this->command->error("English course ({$code}) not found. Run PrimaryLevelSeeder first.");
                return;
            }
            $this->command->info("Found course: {$course->name} [{$code}] (id: {$course->id})");

            $existingChapters = DB::table('chapters')->where('course_id', $course->id)->pluck('id');
            if ($existingChapters->isNotEmpty()) {
                $existingTopics = DB::table('topics')->whereIn('chapter_id', $existingChapters)->pluck('id');
                if ($existingTopics->isNotEmpty()) {
                    DB::table('sub_topics')->whereIn('topic_id', $existingTopics)->delete();
                    $this->command->info("  Cleaned " . $existingTopics->count() . " existing subtopics");
                }
                DB::table('topics')->whereIn('chapter_id', $existingChapters)->delete();
                $this->command->info("  Cleaned " . $existingChapters->count() . " existing chapters");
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

            $this->command->info("  English [{$code}] seeded: {$totalTopics} topics, {$totalSubtopics} subtopics.");
        }
    }

    private function getCurriculumData(): array
    {
        return [
            [
                'title' => 'Unit 1: Sustainable Development',
                'description' => 'Language competencies centered on national development themes, environmental trade-offs, and infrastructure.',
                'topics' => [
                    [
                        'name' => '1.1 Listening & Speaking Skills',
                        'description' => 'Listening for themes in development projects; debating environmental trade-offs.',
                        'subtopics' => [
                            ['name' => 'Listening for development project themes', 'content' => 'Identifying main ideas and supporting details in lectures and discussions about sustainable development initiatives.'],
                            ['name' => 'Debating environmental trade-offs', 'content' => 'Expressing and defending opinions on the balance between economic growth and environmental protection.'],
                        ],
                    ],
                    [
                        'name' => '1.2 Reading & Vocabulary',
                        'description' => 'Reading comprehension on sustainable goals; matching context clues for growth and industrial indicators.',
                        'subtopics' => [
                            ['name' => 'Reading comprehension on sustainable goals', 'content' => 'Understanding texts about the UN Sustainable Development Goals, national development plans, and progress indicators.'],
                            ['name' => 'Context clues for growth and industrial indicators', 'content' => 'Using context to infer meaning of vocabulary related to GDP, industrialization, literacy rates, and economic metrics.'],
                        ],
                    ],
                    [
                        'name' => '1.3 Grammar Focus',
                        'description' => 'Advanced uses of the Present Perfect and Present Perfect Continuous tenses.',
                        'subtopics' => [
                            ['name' => 'Present Perfect tense: formation and usage', 'content' => 'Have/has + past participle; connecting past actions to present relevance; with for/since/yet/already/just.'],
                            ['name' => 'Present Perfect Continuous tense: formation and usage', 'content' => 'Have/has been + verb-ing; emphasizing duration and ongoing relevance of past actions; distinguishing from Present Perfect.'],
                        ],
                    ],
                    [
                        'name' => '1.4 Writing Skills',
                        'description' => 'Structuring cause-and-effect essays related to infrastructure development.',
                        'subtopics' => [
                            ['name' => 'Cause-and-effect essay structure', 'content' => 'Introduction with thesis, body paragraphs linking causes to effects, topic sentences, and concluding summary.'],
                            ['name' => 'Writing about infrastructure development', 'content' => 'Using appropriate connectors (therefore, consequently, as a result, due to) to link infrastructure projects to their outcomes.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 2: Time Management',
                'description' => 'Language skills around academic productivity, scheduling, and procrastination.',
                'topics' => [
                    [
                        'name' => '2.1 Listening & Speaking Skills',
                        'description' => 'Following advice columns and lectures on academic productivity.',
                        'subtopics' => [
                            ['name' => 'Listening to productivity lectures', 'content' => 'Identifying key advice, strategies, and examples in talks about managing time effectively.'],
                            ['name' => 'Discussing academic productivity', 'content' => 'Participating in conversations about study schedules, prioritization, and overcoming procrastination.'],
                        ],
                    ],
                    [
                        'name' => '2.2 Reading & Vocabulary',
                        'description' => 'Analytical reading on procrastination; idiomatic expressions related to time scheduling.',
                        'subtopics' => [
                            ['name' => 'Analytical reading on procrastination', 'content' => 'Reading and analyzing texts about why people procrastinate and strategies to overcome it.'],
                            ['name' => 'Idiomatic expressions related to time', 'content' => 'Understanding and using idioms: "against the clock," "in the nick of time," "kill time," "time flies," "burn the midnight oil."'],
                        ],
                    ],
                    [
                        'name' => '2.3 Grammar Focus',
                        'description' => 'Distinguishing between conditional sentences (Type 1, Type 2, and Type 3).',
                        'subtopics' => [
                            ['name' => 'Zero and First Conditionals', 'content' => 'Zero: if + present, present (general truths); First: if + present, will + base (real/possible future situations).'],
                            ['name' => 'Second Conditional', 'content' => 'If + past simple, would + base verb; hypothetical or unreal present situations; "If I were..." for wishes.'],
                            ['name' => 'Third Conditional', 'content' => 'If + past perfect, would have + past participle; unreal past situations and their imagined outcomes.'],
                        ],
                    ],
                    [
                        'name' => '2.4 Writing Skills',
                        'description' => 'Drafting formal emails and requesting timeline extensions.',
                        'subtopics' => [
                            ['name' => 'Formal email structure', 'content' => 'Subject line, formal salutation, clear purpose statement, body paragraphs, polite closing, and signature.'],
                            ['name' => 'Requesting timeline extensions', 'content' => 'Polite request language: "I would like to request," "I kindly ask," "Would it be possible to extend..." with justification.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 3: Evidence on Traffic Accidents',
                'description' => 'Language skills for interpreting official records, data, and writing factual reports.',
                'topics' => [
                    [
                        'name' => '3.1 Listening & Speaking Skills',
                        'description' => 'Interpreting police records and oral reports on road safety.',
                        'subtopics' => [
                            ['name' => 'Interpreting official oral reports', 'content' => 'Listening to and summarizing police reports, witness statements, and road safety announcements.'],
                            ['name' => 'Discussing road safety', 'content' => 'Participating in conversations about traffic rules, accident prevention, and community safety measures.'],
                        ],
                    ],
                    [
                        'name' => '3.2 Reading & Vocabulary',
                        'description' => 'Scanning data charts and safety briefs; traffic-related terminology.',
                        'subtopics' => [
                            ['name' => 'Scanning data charts and safety briefs', 'content' => 'Extracting specific information from accident statistics, safety guidelines, and official notices.'],
                            ['name' => 'Traffic-related vocabulary', 'content' => 'Terms: collision, intersection, pedestrian, right-of-way, speed limit, license suspension, fatality rate, seatbelt.'],
                        ],
                    ],
                    [
                        'name' => '3.3 Grammar Focus',
                        'description' => 'Passive voice structures across complex past and perfect tenses.',
                        'subtopics' => [
                            ['name' => 'Passive voice in simple past and present', 'content' => 'Past: was/were + past participle; Present: is/am/are + past participle; when the doer is unknown or unimportant.'],
                            ['name' => 'Passive voice in perfect and future tenses', 'content' => 'Present perfect: has/have been + past participle; Future: will be + past participle; passive in reported speech.'],
                        ],
                    ],
                    [
                        'name' => '3.4 Writing Skills',
                        'description' => 'Reporting official statements and writing clear, factual event summaries.',
                        'subtopics' => [
                            ['name' => 'Reporting official statements', 'content' => 'Using reported speech and neutral tone to convey official information accurately.'],
                            ['name' => 'Writing factual event summaries', 'content' => 'Who, what, when, where, why, how structure; objective language; chronological ordering of events.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 4: Natural Resource Management',
                'description' => 'Language skills for ecological texts, conservation discussions, and problem-solution writing.',
                'topics' => [
                    [
                        'name' => '4.1 Listening & Speaking Skills',
                        'description' => 'Group discussions on deforestation and community conservation solutions.',
                        'subtopics' => [
                            ['name' => 'Participating in conservation discussions', 'content' => 'Expressing opinions on deforestation causes and effects; proposing community-based solutions.'],
                            ['name' => 'Presenting conservation proposals', 'content' => 'Speaking clearly about environmental protection strategies with supporting evidence.'],
                        ],
                    ],
                    [
                        'name' => '4.2 Reading & Vocabulary',
                        'description' => 'Expository texts on soil erosion and biodiversity; scientific prefixes and suffixes.',
                        'subtopics' => [
                            ['name' => 'Reading expository texts on environmental topics', 'content' => 'Understanding informational texts about soil erosion, biodiversity loss, and conservation efforts.'],
                            ['name' => 'Scientific prefixes and suffixes', 'content' => 'Prefixes: anti-, bio-, eco-, geo-, hydro-, poly-; Suffixes: -logy, -tion, -ment, -ism, -osis; building scientific vocabulary.'],
                        ],
                    ],
                    [
                        'name' => '4.3 Grammar Focus',
                        'description' => 'Relative clauses (defining vs. non-defining relative pronouns).',
                        'subtopics' => [
                            ['name' => 'Defining relative clauses', 'content' => 'Essential information clauses using who, which, that, where, whose; no commas; cannot be removed without changing meaning.'],
                            ['name' => 'Non-defining relative clauses', 'content' => 'Additional information clauses set off by commas; using who, which, whose; can be removed without changing core meaning.'],
                        ],
                    ],
                    [
                        'name' => '4.4 Writing Skills',
                        'description' => 'Crafting problem-and-solution paragraphs for ecological issues.',
                        'subtopics' => [
                            ['name' => 'Problem-solution paragraph structure', 'content' => 'State the problem clearly, explain causes, propose specific solutions, and suggest expected outcomes.'],
                            ['name' => 'Writing about ecological issues', 'content' => 'Using vocabulary and connectors appropriate for environmental writing: moreover, furthermore, in order to, by implementing.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 5: Mechanized Agriculture',
                'description' => 'Language skills for agricultural texts, process explanation, and reported speech.',
                'topics' => [
                    [
                        'name' => '5.1 Listening & Speaking Skills',
                        'description' => 'Lectures explaining mechanical farming tools and irrigation systems.',
                        'subtopics' => [
                            ['name' => 'Listening to agricultural lectures', 'content' => 'Understanding descriptions of tractors, plows, seed drills, drip irrigation, and center-pivot systems.'],
                            ['name' => 'Explaining farming processes', 'content' => 'Orally describing step-by-step mechanized farming procedures using sequential language.'],
                        ],
                    ],
                    [
                        'name' => '5.2 Reading & Vocabulary',
                        'description' => 'Reading about traditional vs. mechanized cultivation; agricultural compound words.',
                        'subtopics' => [
                            ['name' => 'Comparing traditional and mechanized farming', 'content' => 'Reading texts that contrast manual labor with machine-assisted agriculture, including yield comparisons.'],
                            ['name' => 'Agricultural compound words', 'content' => 'Terms: tractor-trailer, rain-fed, farmstead, greenhouse, farmland, haystack, plowshare, soil-conservation.'],
                        ],
                    ],
                    [
                        'name' => '5.3 Grammar Focus',
                        'description' => 'Reporting verbs and shifting tenses in indirect/reported speech.',
                        'subtopics' => [
                            ['name' => 'Reported speech: statements', 'content' => 'He said that...; tense backshift (present → past, past → past perfect); pronoun and time expression changes.'],
                            ['name' => 'Reported speech: questions and commands', 'content' => 'He asked whether/if...; He told me to...; reporting WH-questions and imperative sentences.'],
                        ],
                    ],
                    [
                        'name' => '5.4 Writing Skills',
                        'description' => 'Explaining mechanical processes using sequential linkers (first, subsequently, finally).',
                        'subtopics' => [
                            ['name' => 'Process explanation writing', 'content' => 'Step-by-step descriptions using sequencers: firstly, secondly, then, next, after that, subsequently, finally, ultimately.'],
                            ['name' => 'Writing about agricultural machinery', 'content' => 'Technical descriptions of how machines work, their components, and their role in improving productivity.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 6: Green Economies',
                'description' => 'Language skills for renewable energy topics, economic vocabulary, and argumentative writing.',
                'topics' => [
                    [
                        'name' => '6.1 Listening & Speaking Skills',
                        'description' => 'Presentations focusing on renewable energy sources (hydroelectric, wind, solar power).',
                        'subtopics' => [
                            ['name' => 'Listening to renewable energy presentations', 'content' => 'Understanding information about hydroelectric dams, wind farms, and solar panel installations in Ethiopia.'],
                            ['name' => 'Presenting on green energy', 'content' => 'Delivering clear presentations about renewable energy advantages, challenges, and future potential.'],
                        ],
                    ],
                    [
                        'name' => '6.2 Reading & Vocabulary',
                        'description' => 'Comparative reading on carbon credits; economic and climate-centered vocabulary.',
                        'subtopics' => [
                            ['name' => 'Reading about carbon credits and green economics', 'content' => 'Understanding texts on carbon trading, renewable energy subsidies, and green investment strategies.'],
                            ['name' => 'Economic and climate vocabulary', 'content' => 'Terms: carbon footprint, emission trading, renewable subsidy, green bond, fossil fuel divestment, sustainability index.'],
                        ],
                    ],
                    [
                        'name' => '6.3 Grammar Focus',
                        'description' => 'Modal verbs for necessity, obligation, and high probability (must, should, ought to, may).',
                        'subtopics' => [
                            ['name' => 'Must, have to, and ought to for obligation', 'content' => 'Strong obligation: must/have to; moral obligation: ought to; differences in formality and strength.'],
                            ['name' => 'May, might, must for probability', 'content' => 'Possibility: may/might + base; logical certainty: must + base (deduction); "must be" vs. "may be."'],
                        ],
                    ],
                    [
                        'name' => '6.4 Writing Skills',
                        'description' => 'Writing well-supported argumentative essays on green investments vs. fast industrialization.',
                        'subtopics' => [
                            ['name' => 'Argumentative essay structure', 'content' => 'Introduction with clear position, body paragraphs with evidence and counterarguments, strong conclusion.'],
                            ['name' => 'Writing about green economies', 'content' => 'Balancing economic growth arguments with environmental sustainability evidence; using concession and rebuttal.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 7: National Pride',
                'description' => 'Language skills for cultural heritage, historical texts, and descriptive writing.',
                'topics' => [
                    [
                        'name' => '7.1 Listening & Speaking Skills',
                        'description' => 'Storytelling sessions focused on Ethiopian historical victories and cultural heritage.',
                        'subtopics' => [
                            ['name' => 'Listening to historical narratives', 'content' => 'Understanding accounts of Ethiopian victories (Battle of Adwa, etc.) and cultural traditions.'],
                            ['name' => 'Storytelling and cultural presentation', 'content' => 'Orally narrating historical events and cultural practices with appropriate vocabulary and expression.'],
                        ],
                    ],
                    [
                        'name' => '7.2 Reading & Vocabulary',
                        'description' => 'Literary profiles of historical figures; synonyms and advanced adjectives describing character traits.',
                        'subtopics' => [
                            ['name' => 'Reading biographical texts', 'content' => 'Comprehending profiles of Ethiopian historical figures and their contributions to national development.'],
                            ['name' => 'Character-describing vocabulary', 'content' => 'Advanced adjectives: resilient, tenacious, visionary, benevolent, indomitable, steadfast; synonym pairs and nuanced meanings.'],
                        ],
                    ],
                    [
                        'name' => '7.3 Grammar Focus',
                        'description' => 'Inversion patterns for emphasis (e.g., Not only did they... but they also...).',
                        'subtopics' => [
                            ['name' => 'Negative adverb inversion', 'content' => 'Not only... but also; Never before had...; Not until...; Seldom/Rarely...; Inversion after negative or limiting expressions.'],
                            ['name' => 'Other emphatic structures', 'content' => 'Only then...; Hardly/Scarcely... when...; No sooner... than...; So + adjective + be... that...; What a...!'],
                        ],
                    ],
                    [
                        'name' => '7.4 Writing Skills',
                        'description' => 'Descriptive essays focused on national architectural wonders or intangible heritages.',
                        'subtopics' => [
                            ['name' => 'Descriptive essay techniques', 'content' => 'Sensory details, spatial organization, figurative language, and vivid vocabulary to bring subjects to life.'],
                            ['name' => 'Writing about Ethiopian heritage', 'content' => 'Describing landmarks (Obelisks of Axum, Lalibela churches, Fasil Ghebbi) and intangible heritage (music, coffee ceremony).'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 8: Telemedicine',
                'description' => 'Language skills for digital health technology, technical reading, and formal business writing.',
                'topics' => [
                    [
                        'name' => '8.1 Listening & Speaking Skills',
                        'description' => 'Radio features introducing distant healthcare diagnostics and satellite clinics.',
                        'subtopics' => [
                            ['name' => 'Listening to telemedicine features', 'content' => 'Understanding radio programs about remote consultations, mobile health apps, and satellite clinic operations.'],
                            ['name' => 'Discussing digital health services', 'content' => 'Participating in conversations about the benefits and challenges of telemedicine in rural areas.'],
                        ],
                    ],
                    [
                        'name' => '8.2 Reading & Vocabulary',
                        'description' => 'Technical texts detailing digital health expansion; roots and suffixes in technological terminology.',
                        'subtopics' => [
                            ['name' => 'Reading about digital health expansion', 'content' => 'Understanding texts about telemedicine platforms, electronic health records, and remote diagnostics.'],
                            ['name' => 'Technology word roots and suffixes', 'content' => 'Roots: tele- (far), bio- (life), patho- (disease), -ics (study of), -tion (process), -logy (science of); building tech vocabulary.'],
                        ],
                    ],
                    [
                        'name' => '8.3 Grammar Focus',
                        'description' => 'Subjunctive structures and expressing hypothetical wishes (I wish I had..., it is vital that...).',
                        'subtopics' => [
                            ['name' => 'Wish clauses for past and present', 'content' => 'Present wish: I wish + past simple (I wish I had more time); Past wish: I wish + past perfect (I wish I had studied harder).'],
                            ['name' => 'Subjunctive in formal English', 'content' => 'It is vital/essential/important that + subject + base verb; I suggest/recommend that + subject + base verb; formal subjunctive mood.'],
                        ],
                    ],
                    [
                        'name' => '8.4 Writing Skills',
                        'description' => 'Constructing business letters detailing formal proposals for digital service upgrades.',
                        'subtopics' => [
                            ['name' => 'Formal business letter format', 'content' => 'Sender address, date, recipient address, salutation, subject line, body (purpose, details, benefits, request), closing.'],
                            ['name' => 'Writing service upgrade proposals', 'content' => 'Clearly stating the proposal, outlining benefits, providing evidence of need, requesting approval or meeting.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
