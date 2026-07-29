<?php

namespace Database\Seeders\System;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class QuizSystemSeeder extends Seeder
{
    private array $gkQuestions = [
        [
            'text' => 'What is the largest planet in our solar system?',
            'options' => ['Mars', 'Jupiter', 'Saturn', 'Neptune'],
            'correct' => 1,
            'explanation' => 'Jupiter is the largest planet in our solar system with a mass more than twice that of all other planets combined.',
        ],
        [
            'text' => 'Which country is known as the Land of the Rising Sun?',
            'options' => ['China', 'South Korea', 'Japan', 'Thailand'],
            'correct' => 2,
            'explanation' => 'Japan is called the Land of the Rising Sun because it lies to the east of the Asian mainland, where the sun rises.',
        ],
        [
            'text' => 'What is the chemical symbol for water?',
            'options' => ['O2', 'CO2', 'H2O', 'NaCl'],
            'correct' => 2,
            'explanation' => 'H2O is the chemical formula for water, consisting of two hydrogen atoms and one oxygen atom.',
        ],
        [
            'text' => 'How many continents are there on Earth?',
            'options' => ['5', '6', '7', '8'],
            'correct' => 2,
            'explanation' => 'There are 7 continents: Africa, Antarctica, Asia, Australia, Europe, North America, and South America.',
        ],
        [
            'text' => 'What is the hardest natural substance on Earth?',
            'options' => ['Gold', 'Iron', 'Diamond', 'Quartz'],
            'correct' => 2,
            'explanation' => 'Diamond is the hardest known natural substance, rating 10 on the Mohs hardness scale.',
        ],
        [
            'text' => 'Which gas do plants absorb from the atmosphere?',
            'options' => ['Oxygen', 'Nitrogen', 'Carbon Dioxide', 'Hydrogen'],
            'correct' => 2,
            'explanation' => 'Plants absorb carbon dioxide (CO2) during photosynthesis to produce glucose and oxygen.',
        ],
        [
            'text' => 'What is the capital of Australia?',
            'options' => ['Sydney', 'Melbourne', 'Canberra', 'Brisbane'],
            'correct' => 2,
            'explanation' => 'Canberra is the capital city of Australia, not Sydney or Melbourne as commonly assumed.',
        ],
        [
            'text' => 'Which organ in the human body is responsible for pumping blood?',
            'options' => ['Brain', 'Lungs', 'Heart', 'Liver'],
            'correct' => 2,
            'explanation' => 'The heart pumps blood through the circulatory system, supplying oxygen and nutrients to the body.',
        ],
        [
            'text' => 'What is the speed of light approximately?',
            'options' => ['300,000 km/s', '150,000 km/s', '500,000 km/s', '100,000 km/s'],
            'correct' => 0,
            'explanation' => 'The speed of light in a vacuum is approximately 300,000 kilometers per second (299,792,458 m/s).',
        ],
        [
            'text' => 'Which planet is known as the Red Planet?',
            'options' => ['Venus', 'Mars', 'Jupiter', 'Mercury'],
            'correct' => 1,
            'explanation' => 'Mars is called the Red Planet because of iron oxide (rust) on its surface giving it a reddish appearance.',
        ],
        [
            'text' => 'What is the largest ocean on Earth?',
            'options' => ['Atlantic Ocean', 'Indian Ocean', 'Arctic Ocean', 'Pacific Ocean'],
            'correct' => 3,
            'explanation' => 'The Pacific Ocean is the largest and deepest ocean, covering more than 60 million square miles.',
        ],
        [
            'text' => 'Who painted the Mona Lisa?',
            'options' => ['Michelangelo', 'Leonardo da Vinci', 'Raphael', 'Donatello'],
            'correct' => 1,
            'explanation' => 'Leonardo da Vinci painted the Mona Lisa between 1503 and 1519. It hangs in the Louvre Museum in Paris.',
        ],
        [
            'text' => 'What is the boiling point of water at sea level in Celsius?',
            'options' => ['90°C', '100°C', '110°C', '120°C'],
            'correct' => 1,
            'explanation' => 'Water boils at 100°C (212°F) at sea level under standard atmospheric pressure.',
        ],
        [
            'text' => 'Which element has the atomic number 1?',
            'options' => ['Helium', 'Oxygen', 'Carbon', 'Hydrogen'],
            'correct' => 3,
            'explanation' => 'Hydrogen has the atomic number 1, making it the lightest and most abundant element in the universe.',
        ],
        [
            'text' => 'What is the currency of Japan?',
            'options' => ['Yuan', 'Won', 'Yen', 'Baht'],
            'correct' => 2,
            'explanation' => 'The Japanese Yen (¥) is the official currency of Japan.',
        ],
        [
            'text' => 'How many bones are in the adult human body?',
            'options' => ['186', '196', '206', '216'],
            'correct' => 2,
            'explanation' => 'An adult human body has 206 bones. Babies are born with about 270 bones that fuse as they grow.',
        ],
        [
            'text' => 'Which river is the longest in the world?',
            'options' => ['Amazon', 'Nile', 'Mississippi', 'Yangtze'],
            'correct' => 1,
            'explanation' => 'The Nile River is traditionally considered the longest river at approximately 6,650 km, though some measurements suggest the Amazon may be longer.',
        ],
        [
            'text' => 'What year did World War II end?',
            'options' => ['1943', '1944', '1945', '1946'],
            'correct' => 2,
            'explanation' => 'World War II ended in 1945 with the surrender of Germany in May and Japan in September.',
        ],
        [
            'text' => 'What is the main language spoken in Brazil?',
            'options' => ['Spanish', 'Portuguese', 'French', 'English'],
            'correct' => 1,
            'explanation' => 'Portuguese is the official and most widely spoken language in Brazil, a legacy of Portuguese colonization.',
        ],
        [
            'text' => 'What is the smallest prime number?',
            'options' => ['0', '1', '2', '3'],
            'correct' => 2,
            'explanation' => '2 is the smallest prime number and the only even prime number.',
        ],
        [
            'text' => 'Which blood type is known as the universal donor?',
            'options' => ['A+', 'B+', 'AB+', 'O-'],
            'correct' => 3,
            'explanation' => 'O- blood type is the universal donor because it can be transfused to patients of any blood type.',
        ],
        [
            'text' => 'What is the tallest mountain in the world?',
            'options' => ['K2', 'Kangchenjunga', 'Mount Everest', 'Lhotse'],
            'correct' => 2,
            'explanation' => 'Mount Everest is the tallest mountain above sea level at 8,849 meters (29,032 feet).',
        ],
        [
            'text' => 'Which vitamin is produced when the skin is exposed to sunlight?',
            'options' => ['Vitamin A', 'Vitamin B', 'Vitamin C', 'Vitamin D'],
            'correct' => 3,
            'explanation' => 'Vitamin D is synthesized in the skin upon exposure to ultraviolet B rays from sunlight.',
        ],
        [
            'text' => 'What is the largest desert in the world?',
            'options' => ['Sahara', 'Gobi', 'Antarctic', 'Arabian'],
            'correct' => 2,
            'explanation' => 'The Antarctic Desert is the largest desert at about 14.2 million km². Deserts are defined by low precipitation, not temperature.',
        ],
        [
            'text' => 'How many sides does a hexagon have?',
            'options' => ['5', '6', '7', '8'],
            'correct' => 1,
            'explanation' => 'A hexagon is a polygon with 6 sides and 6 angles.',
        ],
        [
            'text' => 'What is the freezing point of water in Fahrenheit?',
            'options' => ['0°F', '32°F', '100°F', '212°F'],
            'correct' => 1,
            'explanation' => 'Water freezes at 32°F (0°C) at standard atmospheric pressure.',
        ],
        [
            'text' => 'Which country has the most population in the world?',
            'options' => ['United States', 'India', 'China', 'Indonesia'],
            'correct' => 1,
            'explanation' => 'India surpassed China as the most populous country in 2023 with over 1.4 billion people.',
        ],
        [
            'text' => 'What gas do humans breathe in to survive?',
            'options' => ['Carbon Dioxide', 'Nitrogen', 'Oxygen', 'Helium'],
            'correct' => 2,
            'explanation' => 'Humans need oxygen to survive. It is used by cells to convert glucose into energy through cellular respiration.',
        ],
        [
            'text' => 'What is the main ingredient in guacamole?',
            'options' => ['Tomato', 'Avocado', 'Onion', 'Pepper'],
            'correct' => 1,
            'explanation' => 'Avocado is the main ingredient in guacamole, a popular Mexican dip.',
        ],
        [
            'text' => 'How many planets are in our solar system?',
            'options' => ['7', '8', '9', '10'],
            'correct' => 1,
            'explanation' => 'There are 8 planets in our solar system: Mercury, Venus, Earth, Mars, Jupiter, Saturn, Uranus, and Neptune.',
        ],
        [
            'text' => 'What is the currency of the United Kingdom?',
            'options' => ['Euro', 'Dollar', 'Pound Sterling', 'Franc'],
            'correct' => 2,
            'explanation' => 'The Pound Sterling (£) is the official currency of the United Kingdom.',
        ],
        [
            'text' => 'Which ocean lies between Africa and Australia?',
            'options' => ['Atlantic', 'Pacific', 'Indian', 'Arctic'],
            'correct' => 2,
            'explanation' => 'The Indian Ocean is the third-largest ocean, located between Africa, Asia, Australia, and the Southern Ocean.',
        ],
        [
            'text' => 'What is the process by which plants make their own food?',
            'options' => ['Respiration', 'Fermentation', 'Photosynthesis', 'Digestion'],
            'correct' => 2,
            'explanation' => 'Photosynthesis is the process by which green plants use sunlight, CO2, and water to produce glucose and oxygen.',
        ],
        [
            'text' => 'Who wrote the play Romeo and Juliet?',
            'options' => ['Charles Dickens', 'William Shakespeare', 'Jane Austen', 'Mark Twain'],
            'correct' => 1,
            'explanation' => 'William Shakespeare wrote Romeo and Juliet around 1594-1596. It is one of the most famous love stories ever written.',
        ],
        [
            'text' => 'What is the square root of 144?',
            'options' => ['10', '11', '12', '14'],
            'correct' => 2,
            'explanation' => 'The square root of 144 is 12, since 12 × 12 = 144.',
        ],
        [
            'text' => 'Which continent is Egypt located in?',
            'options' => ['Asia', 'Europe', 'Africa', 'Middle East'],
            'correct' => 2,
            'explanation' => 'Egypt is located in northeastern Africa, though the Sinai Peninsula extends into western Asia.',
        ],
        [
            'text' => 'What is the closest star to Earth?',
            'options' => ['Sirius', 'Proxima Centauri', 'The Sun', 'Alpha Centauri'],
            'correct' => 2,
            'explanation' => 'The Sun is the closest star to Earth at about 93 million miles (150 million km) away.',
        ],
        [
            'text' => 'How many hours are there in a day?',
            'options' => ['12', '20', '24', '48'],
            'correct' => 2,
            'explanation' => 'There are 24 hours in a day, which is the time it takes Earth to complete one full rotation on its axis.',
        ],
        [
            'text' => 'What sport is associated with Wimbledon?',
            'options' => ['Golf', 'Cricket', 'Tennis', 'Football'],
            'correct' => 2,
            'explanation' => 'Wimbledon is the oldest and most prestigious tennis tournament, held annually in London since 1877.',
        ],
        [
            'text' => 'What is the largest land animal?',
            'options' => ['Rhinoceros', 'Hippopotamus', 'Elephant', 'Giraffe'],
            'correct' => 2,
            'explanation' => 'The African elephant is the largest land animal, weighing up to 6,000 kg (13,000 lbs).',
        ],
        [
            'text' => 'Which element makes up most of the Earth\'s atmosphere?',
            'options' => ['Oxygen', 'Carbon Dioxide', 'Nitrogen', 'Argon'],
            'correct' => 2,
            'explanation' => 'Nitrogen makes up approximately 78% of Earth\'s atmosphere, while oxygen makes up about 21%.',
        ],
        [
            'text' => 'In which year did the Titanic sink?',
            'options' => ['1905', '1912', '1920', '1930'],
            'correct' => 1,
            'explanation' => 'The RMS Titanic sank on April 15, 1912, after hitting an iceberg during its maiden voyage.',
        ],
        [
            'text' => 'What is the primary function of red blood cells?',
            'options' => ['Fight infection', 'Carry oxygen', 'Clot blood', 'Produce hormones'],
            'correct' => 1,
            'explanation' => 'Red blood cells carry oxygen from the lungs to body tissues and return carbon dioxide to the lungs.',
        ],
        [
            'text' => 'Which programming language is known as the language of the web?',
            'options' => ['Python', 'Java', 'JavaScript', 'C++'],
            'correct' => 2,
            'explanation' => 'JavaScript is the primary programming language for web development, running in every modern browser.',
        ],
        [
            'text' => 'What is the currency of Ethiopia?',
            'options' => ['Dollar', 'Shilling', 'Birr', 'Naira'],
            'correct' => 2,
            'explanation' => 'The Ethiopian Birr (ETB) is the official currency of Ethiopia.',
        ],
        [
            'text' => 'What is the largest organ in the human body?',
            'options' => ['Heart', 'Liver', 'Skin', 'Brain'],
            'correct' => 2,
            'explanation' => 'The skin is the largest organ in the human body, covering approximately 20 square feet in adults.',
        ],
        [
            'text' => 'How many chromosomes do humans have?',
            'options' => ['23', '44', '46', '48'],
            'correct' => 2,
            'explanation' => 'Humans have 46 chromosomes (23 pairs) in each somatic cell.',
        ],
    ];

    public function run(): void
    {
        $this->command->info('Seeding Quiz System with General Knowledge Questions...');

        // Create Quiz category
        $quizCategory = ExamCategory::updateOrCreate(
            ['slug' => 'quiz'],
            [
                'name' => 'Quiz',
                'description' => 'Daily quiz competitions with 24-minute time limit',
            ]
        );
        $this->command->info('  ✓ Quiz category created');

        // Create daily-quiz category too
        ExamCategory::updateOrCreate(
            ['slug' => 'daily-quiz'],
            [
                'name' => 'Daily Quiz',
                'description' => 'Daily quiz challenges',
            ]
        );

        $admin = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first();
        $createdBy = $admin?->id ?? 1;

        // Create 5 quiz exams (one per day for the last 5 days)
        $quizzes = [];
        for ($i = 0; $i < 5; $i++) {
            $date = Carbon::now()->subDays($i);
            $title = 'Quiz - ' . $date->format('M d');
            $quizzes[] = Exam::updateOrCreate(
                ['category_id' => $quizCategory->id, 'exam_title' => $title],
                [
                    'total_time' => 1440,
                    'created_by' => $createdBy,
                    'is_active' => true,
                    'is_premium' => true,
                    'department_id' => null,
                ]
            );
        }
        $this->command->info('  ✓ 5 Quiz exams created');

        // Shuffle questions and assign to quizzes
        $shuffled = $this->gkQuestions;
        shuffle($shuffled);

        foreach ($quizzes as $quizIndex => $quiz) {
            if (!$quiz || !$quiz->getKey()) {
                $this->command->warn("  Skipping quiz at index {$quizIndex} — invalid ID");
                continue;
            }
            if ($quiz->questions()->count() >= 10) {
                continue;
            }

            // Each quiz gets 10 unique questions
            $startIdx = ($quizIndex * 10) % count($shuffled);
            $quizQuestions = [];
            for ($i = 0; $i < 10; $i++) {
                $quizQuestions[] = $shuffled[($startIdx + $i) % count($shuffled)];
            }

            $order = 1;
            foreach ($quizQuestions as $gk) {
                $q = Question::create([
                    'question_text' => $gk['text'],
                    'question_type' => 'multiple_choice',
                    'created_by' => $createdBy,
                    'approved' => true,
                    'explanation' => $gk['explanation'] ?? null,
                    'difficulty' => 'easy',
                ]);

                // Attach to exam via pivot
                \DB::table('exam_questions')->insert([
                    'exam_id' => $quiz->id,
                    'question_id' => $q->id,
                    'order_number' => $order,
                    'points' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Create options
                foreach ($gk['options'] as $optIdx => $optText) {
                    QuestionOption::create([
                        'question_id' => $q->id,
                        'option_text' => $optText,
                        'option_label' => chr(65 + $optIdx), // A, B, C, D
                        'is_correct' => $optIdx === $gk['correct'],
                    ]);
                }

                $order++;
            }
        }
        $this->command->info('  ✓ General knowledge questions seeded for all quizzes');

        // Create sample quiz attempts
        $users = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->take(20)->get();
        foreach (array_slice($quizzes, 0, 3) as $quiz) {
            foreach ($users->take(10) as $user) {
                if (rand(0, 1)) {
                    $correct = rand(6, 10);
                    $wrong = 10 - $correct;
                    ExamAttempt::create([
                        'user_id' => $user->id,
                        'exam_id' => $quiz->id,
                        'start_time' => now()->subDays(rand(1, 5))->subMinutes(20),
                        'end_time' => now()->subDays(rand(1, 5)),
                        'completed_at' => now()->subDays(rand(1, 5)),
                        'score' => $correct * 10,
                        'status' => 'completed',
                        'correct_answers' => $correct,
                        'wrong_answers' => $wrong,
                        'total_questions' => 10,
                        'time_taken' => rand(300, 1440),
                    ]);
                }
            }
        }
        $this->command->info('  ✓ Quiz attempts created');
        $this->command->info('Quiz System Seeding Complete!');
    }
}
