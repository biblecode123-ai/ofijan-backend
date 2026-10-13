<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Support\Facades\DB;

class ExamImportService
{
    public function previewUpdate(array $data)
    {
        $preview = [
            'to_update' => [],
            'conflicts' => [],
        ];
        
        foreach ($data['exams'] as $examData) {
            $exam = Exam::with('questions.options')->find($examData['database_id']);
            if (!$exam) {
                $preview['conflicts'][] = "Exam {$examData['external_id']} not found in database (ID: {$examData['database_id']}).";
                continue;
            }
            
            $examUpdates = [];
            if ($exam->exam_title !== $examData['name']) {
                $examUpdates['exam_title'] = ['old' => $exam->exam_title, 'new' => $examData['name']];
            }
            
            $questionUpdates = [];
            foreach ($examData['questions'] as $qData) {
                $question = $exam->questions->find($qData['database_id']);
                if (!$question) {
                    $preview['conflicts'][] = "Question {$qData['external_id']} not found in exam {$exam->id}.";
                    continue;
                }
                
                $qChanges = [];
                if ($question->question_text !== $qData['question_text']) {
                    $qChanges['question_text'] = ['old' => $question->question_text, 'new' => $qData['question_text']];
                }
                if ($question->explanation !== $qData['explanation']) {
                    $qChanges['explanation'] = ['old' => $question->explanation, 'new' => $qData['explanation']];
                }
                
                if (!empty($qChanges)) {
                    $questionUpdates[] = [
                        'id' => $question->id,
                        'changes' => $qChanges,
                    ];
                }
            }
            
            if (!empty($examUpdates) || !empty($questionUpdates)) {
                $preview['to_update'][] = [
                    'type' => 'exam',
                    'id' => $exam->id,
                    'exam_changes' => $examUpdates,
                    'question_changes' => $questionUpdates,
                ];
            }
        }
        
        return $preview;
    }

    public function applyUpdate(array $data)
    {
        return DB::transaction(function () use ($data) {
            foreach ($data['exams'] as $examData) {
                $exam = Exam::find($examData['database_id']);
                if ($exam) {
                    $exam->update(['exam_title' => $examData['name']]);
                    
                    foreach ($examData['questions'] as $qData) {
                        $question = Question::find($qData['database_id']);
                        if ($question) {
                            $question->update([
                                'question_text' => $qData['question_text'],
                                'explanation' => $qData['explanation'],
                            ]);
                        }
                    }
                }
            }
            return true;
        });
    }

    public function createNewExam(array $data)
    {
        return DB::transaction(function () use ($data) {
            $examData = $data['exam'];
            $exam = Exam::create([
                'exam_title' => $examData['name'],
                'department_id' => $examData['department_id'],
                'category_id' => $examData['category_id'],
                'total_time' => $examData['duration_minutes'] * 60,
                'created_by' => auth()->id(),
            ]);

            foreach ($data['questions'] as $qData) {
                $question = Question::create([
                    'question_text' => $qData['question_text'],
                    'question_type' => $qData['question_type'],
                    'explanation' => $qData['explanation'],
                    'bloom_level' => $qData['bloom_level'],
                    'created_by' => auth()->id(),
                    'exam_id' => $exam->id,
                    'order_number' => $qData['order_number'],
                    'points' => $qData['points'],
                ]);
                
                foreach ($qData['options'] as $oData) {
                    $question->options()->create([
                        'option_text' => $oData['text'],
                        'is_correct' => $oData['is_correct'],
                    ]);
                }
            }
            return $exam;
        });
    }
}
