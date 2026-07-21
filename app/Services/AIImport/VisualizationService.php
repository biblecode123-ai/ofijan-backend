<?php

namespace App\Services\AIImport;

use App\Models\Question;
use Illuminate\Support\Facades\Log;

class VisualizationService
{
    private AIProviderManager $aiManager;

    public function __construct()
    {
        $this->aiManager = new AIProviderManager();
    }

    public function generateForQuestion(Question $question): array
    {
        $systemPrompt = $this->buildSystemPrompt();
        $userPrompt = $this->buildUserPrompt($question);

        $startTime = microtime(true);
        $result = $this->aiManager->generateStructuredResponse($systemPrompt, $userPrompt);
        $elapsed = microtime(true) - $startTime;

        $visualization = $this->parseVisualizationResponse($result);

        $question->update([
            'visualization_type' => $visualization['visualization_type'],
            'visualization_data' => $visualization['visualization_data'],
            'visualization_image_prompt' => $visualization['image_prompt'],
            'visualization_generated' => true,
        ]);

        Log::info("Visualization generated for question {$question->id} in " . round($elapsed, 2) . "s");

        return $visualization;
    }

    public function generateForQuestions(array $questions): array
    {
        $results = [];
        foreach ($questions as $question) {
            try {
                $results[$question->id] = $this->generateForQuestion($question);
            } catch (\Throwable $e) {
                Log::error("Failed to generate visualization for question {$question->id}: " . $e->getMessage());
                $results[$question->id] = ['error' => $e->getMessage()];
            }
        }
        return $results;
    }

    private function buildSystemPrompt(): string
    {
        return <<<'PROMPT'
You are an expert educational instructional designer, curriculum specialist, subject matter expert, and scientific visualization expert.

Your responsibility is to analyze an examination question, understand the educational concept being tested, and generate the best educational visualization for helping students understand the concept.

You are NOT an image caption generator.

You are NOT converting the explanation into an image.

Instead, think exactly like an experienced teacher.

Understand the concept first.

Then decide the most effective visualization.

RULES:
- Return ONLY valid JSON, no markdown, no explanation.
- Do NOT include your internal reasoning in the response.
- Only return the final JSON structure.

Visualization Types - Choose ONE:

diagram, scientific_diagram, anatomy_diagram, flowchart, timeline, cycle, process, comparison, mind_map, concept_map, hierarchy, tree, table, graph, chart, geometry, mathematical_steps, chemical_structure, chemical_reaction, electric_circuit, physics_simulation, ecosystem, food_chain, food_web, map, earth_system, solar_system, algorithm, network, 3d_model, animation, image

If no visualization is useful, return "text_only".

Image Generation Rules:
If an educational illustration is required, set requires_image = true and generate an image_prompt.
The prompt must describe exactly what should appear.
Include: Objects, Labels, Arrows, Directions, Relationships, Scale, Orientation, Educational annotations, White background, Textbook style, Scientific accuracy, Readable labels, No decorative elements, No artistic effects, No watermark, No logo, No unnecessary background.

Educational Quality:
The visualization must: Teach the concept. Not simply repeat the answer. Help students understand WHY the answer is correct. Be appropriate for the student's educational level. Be scientifically accurate. Be suitable for classroom learning.

JSON FORMAT:
{
  "concept": "string - the core concept being tested",
  "learning_objective": "string - what the student should understand",
  "visualization_type": "string - one of the visualization types listed above",
  "requires_image": false,
  "image_prompt": "string or null - detailed image prompt if requires_image is true",
  "visualization_data": {} - structured data for the visualization (steps, nodes, comparisons, etc.),
  "student_focus": ["string"] - key elements students should focus on,
  "keywords": ["string"] - educational keywords,
  "difficulty": "Easy|Medium|Hard",
  "confidence": 0.95
}

Visualization Data Examples:

For cycle/flowchart/process:
{"steps": ["Step 1", "Step 2", "Step 3"]}

For comparison:
{"items": [{"name": "Item 1", "attributes": {"attr1": "val1"}}], "comparison_points": ["point1"]}

For concept_map/mind_map:
{"nodes": [{"id": "1", "label": "Concept", "type": "central"}], "connections": [{"from": "1", "to": "2", "label": "relates to"}]}

For hierarchy/tree:
{"nodes": [{"id": "1", "label": "Root", "level": 0}], "edges": [{"from": "1", "to": "2"}]}

For graph/chart:
{"data_points": [{"label": "Label", "value": 10}], "chart_type": "bar|line|pie"}

For table:
{"headers": ["Col1", "Col2"], "rows": [["val1", "val2"]]}

For mathematical_steps:
{"steps": [{"step": 1, "description": "...", "expression": "..."}]}

For anatomy_diagram/scientific_diagram:
{"parts": [{"id": "1", "label": "Part Name", "position": "top", "description": "..."}]}

For electric_circuit:
{"components": [{"type": "resistor", "label": "R1", "value": "10kΩ"}], "connections": [{"from": "R1", "to": "C1"}]}

For chemical_reaction:
{"reactants": ["H2", "O2"], "products": ["H2O"], "conditions": "ignition", "balanced": "2H2 + O2 → 2H2O"}
PROMPT;
    }

    private function buildUserPrompt(Question $question): string
    {
        $questionText = $question->question_text ?? '';
        $answer = $question->answer ?? '';
        $explanation = $question->explanation ?? '';
        $options = $question->options()->get()->map(fn($o) => "{$o->option_label}) {$o->option_text}" . ($o->is_correct ? ' [CORRECT]' : ''))->implode("\n");

        $subject = $question->course ? $question->course->course_name : '';
        $chapter = $question->chapter ? $question->chapter->chapter_name : '';
        $topic = $question->topic ? $question->topic->topic_name : '';

        $prompt = "Question\n{$questionText}\n\n";
        $prompt .= "Correct Answer\n{$answer}\n\n";

        if ($options) {
            $prompt .= "Options\n{$options}\n\n";
        }

        if ($explanation) {
            $prompt .= "Explanation\n{$explanation}\n\n";
        }

        if ($subject) $prompt .= "Subject\n{$subject}\n\n";
        if ($chapter) $prompt .= "Chapter\n{$chapter}\n\n";
        if ($topic) $prompt .= "Topic\n{$topic}\n\n";

        $prompt .= "Bloom Level\n{$question->bloom_level}\n\n";
        $prompt .= "Difficulty\n{$question->difficulty}\n\n";

        return $prompt;
    }

    private function parseVisualizationResponse(array $result): array
    {
        return [
            'concept' => $result['concept'] ?? '',
            'learning_objective' => $result['learning_objective'] ?? '',
            'visualization_type' => $result['visualization_type'] ?? 'text_only',
            'requires_image' => $result['requires_image'] ?? false,
            'image_prompt' => $result['image_prompt'] ?? null,
            'visualization_data' => $result['visualization_data'] ?? (object) [],
            'student_focus' => $result['student_focus'] ?? [],
            'keywords' => $result['keywords'] ?? [],
            'difficulty' => $result['difficulty'] ?? 'Medium',
            'confidence' => $result['confidence'] ?? 0.95,
        ];
    }
}
