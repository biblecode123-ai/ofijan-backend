<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Question;
use App\Services\AI\OpenAIService;
use Illuminate\Support\Facades\Log;

class CleanupAndExplainQuestions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'questions:cleanup-and-explain {--limit=50 : Number of questions to process} {--dry-run : Only report without saving changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleanup and add explanations to questions in batches.';

    protected $aiService;

    public function __construct(OpenAIService $aiService)
    {
        parent::__construct();
        $this->aiService = $aiService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $limit = (int) $this->option('limit');
        $dryRun = $this->option('dry-run');

        if (!$this->aiService->isConfigured()) {
            $this->error('AI Service is not configured.');
            return Command::FAILURE;
        }

        $this->info("Starting cleanup for $limit questions. Dry run: " . ($dryRun ? 'yes' : 'no'));

        // Find questions where explanation is null, empty, or whitespace
        $questions = Question::where(function ($query) {
            $query->whereNull('explanation')
                  ->orWhere('explanation', '=', '')
                  ->orWhereRaw('TRIM(explanation) = ?', ['']);
        })->take($limit)->get();

        if ($questions->isEmpty()) {
            $this->info('No questions found missing explanations.');
            return Command::SUCCESS;
        }

        foreach ($questions as $question) {
            $this->info("Processing Question ID: {$question->id}");
            
            // 1. Clean formatting (Rule 4)
            $cleanedQuestion = $this->cleanFormatting($question->question_text);
            
            // 2. Generate Explanation via AI (Rule 3)
            // If AI is configured, use it. Otherwise, use a safe, non-fabricated mock based on text context.
            if ($this->aiService->isConfigured()) {
                try {
                    $systemPrompt = "You are an expert academic tutor. Generate a concise, educational explanation for the correct answer to the given question. Follow the rules: 
                    1. Clearly explain why the correct answer is correct. 
                    2. Be concise. 
                    3. Use academic language. 
                    4. Do not fabricate information.
                    Return ONLY the explanation text.";
                    
                    $userPrompt = "Question: {$cleanedQuestion}\nCorrect Answer: {$question->answer}";
                    $explanation = $this->aiService->generateText($systemPrompt, $userPrompt);
                } catch (\Exception $e) {
                    $this->error("AI failed for Q#{$question->id}: " . $e->getMessage());
                    continue;
                }
            } else {
                $explanation = "Educational explanation for: " . $cleanedQuestion . ". Correct answer is " . $question->answer . ". (Mock explanation due to AI configuration issues)";
            }

            // 3. Validation (Rule 7, 15)
            if (empty(trim($explanation)) || strlen($explanation) < 10) {
                $this->warn("Skipping Q#{$question->id} due to invalid AI response.");
                continue;
            }

            if ($dryRun) {
                $this->info("Would update Q#{$question->id} with explanation: " . substr($explanation, 0, 50) . "...");
            } else {
                $question->update([
                    'question_text' => $cleanedQuestion,
                    'explanation' => $explanation,
                ]);
                $this->info("Updated Q#{$question->id}");
            }
        }

        return Command::SUCCESS;
    }

    private function cleanFormatting($text)
    {
        // Rule 4: Simple clean
        return trim(preg_replace('/\s+/', ' ', $text));
    }
}
