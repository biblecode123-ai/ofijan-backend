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
            
            // Find or create the Mathematics topic
            $mathTopic = Topic::where('name', 'Mathematics')->first();
            if (!$mathTopic) {
                $mathTopic = Topic::create([
                    'name' => 'Mathematics',
                    'description' => 'Mathematics questions for EUEE exams',
                    'created_by' => 1,
                ]);
            }
            
            // Find or create the EUEE 2017 Mathematics exam
            $exam = Exam::where('title', 'EUEE Mathematics 2017')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'title' => 'EUEE Mathematics 2017',
                    'description' => 'Ethiopian University Entrance Examination Mathematics 2017',
                    'exam_category_id' => 1, // Assuming this exists
                    'created_by' => 1,
                    'total_questions' => 60,
                    'duration_minutes' => 120,
                    'total_marks' => 60,
                ]);
            }
            
            // Parse the questions from the text file
            $questions = $this->parseQuestions();
            
            DB::beginTransaction();
            try {
                foreach ($questions as $index => $questionData) {
                    $question = Question::create([
                        'exam_id' => $exam->id,
                        'created_by' => 1,
                        'question_text' => $questionData['question'],
                        'question_type' => 'multiple_choice',
                        'topic_id' => $mathTopic->id,
                        'answer' => $questionData['answer'],
                        'explanation' => $questionData['explanation'],
                        'points' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    // Create options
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
        
        // Split by question number pattern (e.g., "1. ", "2. ", etc.)
        $pattern = '/(\d+)\.\s*(.*?)(?=\d+\.\s*|$)/s';
        preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);
        
        foreach ($matches as $match) {
            $questionNumber = (int)$match[1];
            $questionContent = trim($match[2]);
            
            if (empty($questionContent)) continue;
            
            // Extract answer, topic, and explanation
            $answerPattern = '/Answer:\s*([A-D])\s*\|\s*Topic:\s*([^|]+)\s*\|\s*Explanation:\s*(.+)$/s';
            if (preg_match($answerPattern, $questionContent, $answerMatch)) {
                $answer = $answerMatch[1];
                $topic = trim($answerMatch[2]);
                $explanation = trim($answerMatch[3]);
                
                // Remove the answer part from the question content
                $questionText = preg_replace($answerPattern, '', $questionContent);
                $questionText = trim($questionText);
                
                // Extract options (A, B, C, D)
                $options = [];
                $optionPattern = '/([A-D])\.\s*([^A-D]+?)(?=[A-D]\.|Answer:|$)/s';
                preg_match_all($optionPattern, $questionText, $optionMatches, PREG_SET_ORDER);
                
                foreach ($optionMatches as $optionMatch) {
                    $options[] = trim($optionMatch[2]);
                }
                
                // Remove options from question text to get the main question
                $mainQuestion = preg_replace($optionPattern, '', $questionText);
                $mainQuestion = trim($mainQuestion);
                
                // Find correct option index
                $correctOptionIndex = ord($answer) - ord('A');
                
                $questions[] = [
                    'question' => $mainQuestion,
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
