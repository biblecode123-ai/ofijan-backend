<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use App\Models\Exam;

class MathEuee2017Seeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->command->info('Seeding EUEE Mathematics 2017 questions...');

            $mathTopic = Topic::where('topic_name', 'Mathematics')->first();
            if (!$mathTopic) {
                $mathTopic = Topic::create([
                    'topic_name' => 'Mathematics',
                    'created_by' => 1,
                ]);
            }

            $exam = Exam::where('exam_title', 'EUEE Mathematics 2017')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => 'EUEE Mathematics 2017',
                    'category_id' => 1,
                    'total_time' => 120,
                    'created_by' => 1,
                ]);
            }

            $questions = $this->parseQuestions();

            DB::beginTransaction();
            try {
                foreach ($questions as $index => $questionData) {
                    $question = Question::create([
                        'created_by' => 1,
                        'question_text' => $questionData['question_text'],
                        'question_type' => 'multiple_choice',
                        'topic_id' => $mathTopic->id,
                        'points' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                                                'question_id' => $question->id,
                        'exam_id' => $exam->id,
                        'order_number' => $index + 1,
                        'points' => 1,
                    ]);

                    foreach ($questionData['options'] as $optionIndex => $optionText) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optionText,
                            'is_correct' => $optionIndex === $questionData['correct_option_index'],
                        ]);
                    }
                }

                DB::commit();
                $this->command->info("Successfully seeded " . count($questions) . " EUEE Mathematics 2017 questions.");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding EUEE Mathematics 2017 questions: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function parseQuestions(): array
    {
        $content = file_get_contents(database_path('seeders/data/math euee 2017.txt'));
        $questions = [];

        $pattern = '/(\d+)\.\s*(.*?)(?=\d+\.\s*|$)/s';
        preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $questionNumber = (int)$match[1];
            $questionContent = trim($match[2]);

            if (empty($questionContent)) continue;

            $answerPattern = '/Answer:\s*([A-D])\s*\|\s*Topic:\s*([^|]+)\s*\|\s*Explanation:\s*(.+)$/s';
            if (preg_match($answerPattern, $questionContent, $answerMatch)) {
                $answer = $answerMatch[1];
                $topic = trim($answerMatch[2]);
                $explanation = trim($answerMatch[3]);

                $questionText = preg_replace($answerPattern, '', $questionContent);
                $questionText = trim($questionText);

                $options = [];
                $optionPattern = '/([A-D])\.\s*([^A-D]+?)(?=[A-D]\.|Answer:|$)/s';
                preg_match_all($optionPattern, $questionText, $optionMatches, PREG_SET_ORDER);

                foreach ($optionMatches as $optionMatch) {
                    $options[] = trim($optionMatch[2]);
                }

                $mainQuestion = preg_replace($optionPattern, '', $questionText);
                $mainQuestion = trim($mainQuestion);

                $correctOptionIndex = ord($answer) - ord('A');

                $questions[] = [
                    'question_text' => $mainQuestion,
                    'options' => $options,
                    'answer' => $answer,
                    'correct_option_index' => $correctOptionIndex,
                    'explanation' => $explanation,
                    'topic' => $topic,
                ];
            }
        }

        return $questions;
    }
}
