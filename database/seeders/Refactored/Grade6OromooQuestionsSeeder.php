<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6OromooQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'Kutaa 6ffaa — Semester 1 — Bara 2018 (Afaan Oromoo)';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6OromooExamSeeder first.");
            return;
        }

        // Idempotency: skip if questions already exist for this exam
        $existingCount = DB::table('exam_questions')->where('exam_id', $examId)->count();
        if ($existingCount > 0) {
            $this->command->info("Questions for '$examTitle' already exist (" . $existingCount . ' questions). Skipping.');
            return;
        }

        $createdBy = 1;
        $now = now();

        $topicId = DB::table('topics')->where('topic_name', 'Afaan Oromoo')->value('id');
        if (! $topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => 'Afaan Oromoo',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $questions = [
            ['text' => 'Mata-dureen walaloo kanaa ________?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Mana barumsaa', 'B' => 'Gabaa', 'C' => 'Magaalaa', 'D' => 'Mana barumsaa']],
            ['text' => '“100” jechaan yoo barreeffamu ________.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Diba', 'B' => 'Dhiba', 'C' => 'Dhibba', 'D' => 'Dhiibaa']],
            ['text' => 'Faallaan jecha “hedduu” jedhuu ________ ta’a.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Xiqqoo', 'B' => 'Guddaa', 'C' => 'Bal’aa', 'D' => 'Baay’ee']],
            ['text' => 'Waggaa tokko keessatti waqtiilee meeqatu jira?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Sadii', 'B' => 'Afur', 'C' => 'Lama', 'D' => 'Jaha']],
            ['text' => '“Yeroo Bonaa lafatu qotama.” Hima kana keessatti jechi gochima ibsu kami?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Lafatu', 'B' => 'Yeroo', 'C' => 'Bonaa', 'D' => 'Qotama']],
            ['text' => '“Isaan gara Finfinnee deeman.” Hima kana keessatti bamaqaa kan ibsu kami?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Deeman', 'B' => 'Gara', 'C' => 'Isaan', 'D' => 'Finfinnee']],
            ['text' => 'Hiikaan jecha “gargaarsa” jedhuu ________ ta’a.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Jibba', 'B' => 'Jaalala', 'C' => 'Deeggarsa', 'D' => 'Diduu']],
            ['text' => 'Hiikaan jecha “hirmaachuu” maali ta’a?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Jaalala', 'B' => 'Qooddachuu', 'C' => 'Dhoowwuu', 'D' => 'Dhoowwachuu']],
            ['text' => '“Hojiin Rabbirraa fi Kookeet olaanaadha.” Hiikaan jecha jala sararamee ________ ta’a.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Xiqqaa', 'B' => 'Bal’aa', 'C' => 'Salphaa', 'D' => 'Guddaa']],
            ['text' => '“Rabbiraa fi Kookeet barattoota...” jedhu keessatti maxxantuun ________ ta’a.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Hima', 'B' => 'Kookeet', 'C' => 'Barattoota', 'D' => 'Fi']],
            ['text' => '“Inni hojiitti baay’ee cime.” Hima kana keessatti jecha kamitu maxxantuu qaba?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Inni', 'B' => 'Hojii', 'C' => 'Baay’ee', 'D' => 'Cime']],
            ['text' => '“Inni magaalaa Finfinnee ____ gale.” Maxxantuun bakka duwwaatti galu kami?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => '-f', 'B' => '-hin', 'C' => '-tti', 'D' => '-ti']],
            ['text' => '“Gargaarsa namaa irraa duubatti ____ jedhiin.” Maxxantuun iddoo duwwaa galuu qabu kami?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Ni', 'B' => 'Dha', 'C' => 'Hin', 'D' => 'Fi']],
            ['text' => 'Faallaan “halluu adii” maali ta’a?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Burree', 'B' => 'Keelloo', 'C' => 'Gurraacha', 'D' => 'Diimaa']],
            ['text' => 'Faallaan ibsaa tiraafikaa magariisaa ________ ta’a.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Keelloo', 'B' => 'Gurraacha', 'C' => 'Adii', 'D' => 'Diimaa']],
            ['text' => 'Mallattoon tiraafikaa ________ yoo ibse, deemi dha.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Magariisa', 'B' => 'Adii', 'C' => 'Keelloo', 'D' => 'Diimaa']],
            ['text' => 'Halluun tiraafikaa diimaan maal jechuu dha?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Deemi', 'B' => 'Dhaabbadhu', 'C' => 'Adabamte', 'D' => 'Qophaa’i']],
            ['text' => 'Bu’aan nageenya tiraafikaa maali?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Balaa cimsa', 'B' => 'Bu’aa hin qabu', 'C' => 'Balaa ittisa', 'D' => 'Balaaf saaxila']],
            ['text' => 'Halluun diimaan ________ jechuudha.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Fiigi', 'B' => 'Dhaabbadhu', 'C' => 'Ofeegi', 'D' => 'Qophaa’i']],
            ['text' => 'Ibsaan tiraafikii mallattoo ________ agarsiisuun “deemi” jechuudha.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Magariisa', 'B' => 'Diimaa', 'C' => 'Keelloo', 'D' => 'Adii']],
            ['text' => 'Jechi nagaa wal-gaafachuuf fayyadu kami?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Koottu', 'B' => 'Deemi', 'C' => 'Barreessi', 'D' => 'Akkam jirta?']],
            ['text' => '“Akkam bulte?” Deebiin gaaffii kanaa maali?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Akkam oolte?', 'B' => 'Eessa deemta?', 'C' => 'Akkam bulte?', 'D' => 'Maal barbaadda?']],
            ['text' => 'Deebiin sirriin “Akkam ooltaniif?” jedhuuf kami?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Akkam bultan?', 'B' => 'Akkam oolta?', 'C' => 'Nagaan jira', 'D' => 'Akkam ooltan?']],
            ['text' => '“Akkam ooltan?” jedhanii yoo si gaafatan, deebiin sirriin kami?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Nagaan buli', 'B' => 'Fayyaa buli', 'C' => 'Nagaatti', 'D' => 'Koottu']],
            ['text' => 'Namni “Akkam oolte?” yoo siin jedhe, ati maal jetta?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Akkam oolte?', 'B' => 'Akkam bulte?', 'C' => 'Nagaatti', 'D' => 'Akkam oolte?']],
            ['text' => 'Halluun gabatee gurraachaa ________ dha.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Diimaa', 'B' => 'Gurraacha', 'C' => 'Magariisa', 'D' => 'Diimaa']],
            ['text' => 'Halluun ________ magariisa.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Baalaa', 'B' => 'Lafaa', 'C' => 'Samii', 'D' => 'Waraqaa']],
            ['text' => 'Tolaan gabatee gurraacha halluu ________.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Dibe', 'B' => 'Diibaa', 'C' => 'Dibbaa', 'D' => 'Dibbee']],
            ['text' => 'Barsiisonni keenya hunduu uffata adii ________.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Ufaate', 'B' => 'Uffatu', 'C' => 'Uffatte', 'D' => 'Ufatu']],
            ['text' => 'Halluun jabanaa ________ dha.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Gurra', 'B' => 'Gurraacha', 'C' => 'Guura', 'D' => 'Guura']],
            ['text' => 'Inni gara mana barumsaa ________.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Deemte', 'B' => 'Deeman', 'C' => 'Deemne', 'D' => 'Deeme']],
            ['text' => '________ barsiisota mana barumsaa keenyaati.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Isaan', 'B' => 'Ati', 'C' => 'Ishiin', 'D' => 'Inni']],
            ['text' => 'Caaltuun gara Finfinnee ________.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Deema', 'B' => 'Deemne', 'C' => 'Deemte', 'D' => 'Deema']],
            ['text' => 'Jechi “deeggaruu” jedhu hiikni jecha jala sararamee maal ta’a?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Saamu', 'B' => 'Gargaaruu', 'C' => 'Fudhachuu', 'D' => 'Jibbuu']],
            ['text' => 'Jecha sagalee jabaa qabu filadhu.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Adda', 'B' => 'Mala', 'C' => 'Aadaa', 'D' => 'Milmoo']],
            ['text' => 'Jecha irra-butaa qabu filadhu.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Qaalluu', 'B' => 'Misooma', 'C' => 'Barsiisota', 'D' => 'Mooraa']],
            ['text' => 'Kan armaan gadii keessaa kamtu jecha hudhaa qabuudha?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Haala', 'B' => 'Tooftaa', 'C' => 'Baay’ee', 'D' => 'Aadaa']],
            ['text' => 'Jecha maqaa waliinii kami?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Caalaa', 'B' => 'Tufaa', 'C' => 'Muka', 'D' => 'Gammadaa']],
            ['text' => 'Jecha maqaa waliinii keessaa kami?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Hoolaa', 'B' => 'Namoota', 'C' => 'Muka', 'D' => 'Farad']],
            ['text' => 'Jechoota armaan gadii keessaa tokko qeenxee dha.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer in Afaan Oromoo language studies.', 'options' => ['A' => 'Farada', 'B' => 'Mukkeen', 'C' => 'Gaarreen', 'D' => 'Jaldeeyyii']],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'topic_id' => $topicId,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'answer' => $q['answer'],
                'bloom_level' => 'apply',
                'approved' => 1,
                'points' => 1,
                'order_number' => $order,
                'created_by' => $createdBy,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('exam_questions')->insertOrIgnore([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($q['options'] as $key => $optText) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $optText,
                    'is_correct' => ($key == $q['answer']),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $order++;
        }

        $this->command->info("Seeded " . count($questions) . " questions for '$examTitle'.");
    }
}
