<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyPlanResource extends JsonResource
{
    public function toArray($request): array
    {
        $student = $this->whenLoaded('student');
        $department = $this->whenLoaded('department');
        $tasks = $this->whenLoaded('tasks');
        $targets = $this->whenLoaded('targets');
        $availabilities = $this->whenLoaded('availabilities');
        
        // Calculate progress
        $totalTasks = $tasks ? $tasks->count() : 0;
        $completedTasks = $tasks ? $tasks->where('status', 'completed')->count() : 0;
        $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;
        
        // Calculate duration in days
        $startDate = $this->created_at;
        $endDate = $this->exam_date;
        $duration = null;
        if ($startDate && $endDate) {
            $duration = $startDate->diffInDays($endDate);
        }
        
        // Get last activity from tasks or updated_at
        $lastActivity = $this->updated_at;
        if ($tasks && $tasks->isNotEmpty()) {
            $latestTask = $tasks->sortByDesc('updated_at')->first();
            if ($latestTask && $latestTask->updated_at) {
                $lastActivity = $latestTask->updated_at->max($this->updated_at);
            }
        }

        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'student_name' => $student ? $student->name : null,
            'student_email' => $student ? $student->email : null,
            'purpose' => $this->purpose,
            'purpose_label' => $this->getPurposeLabel($this->purpose),
            'department_id' => $this->department_id,
            'department_name' => $department ? $department->name : null,
            'stream' => $this->stream,
            'exam_date' => $this->exam_date ? $this->exam_date->format('Y-m-d') : null,
            'start_date' => $this->created_at ? $this->created_at->format('Y-m-d') : null,
            'status' => $this->status,
            'status_label' => $this->getStatusLabel($this->status),
            'duration_days' => $duration,
            'progress' => $progress,
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'remaining_tasks' => $totalTasks - $completedTasks,
            'last_activity' => $lastActivity ? $lastActivity->format('Y-m-d H:i:s') : null,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i:s') : null,
            'targets' => $targets ? StudyPlanTargetResource::collection($targets) : [],
            'availabilities' => $availabilities ? StudyPlanAvailabilityResource::collection($availabilities) : [],
            'tasks' => $tasks ? StudyPlanTaskResource::collection($tasks) : [],
        ];
    }
    
    private function getPurposeLabel($purpose): string
    {
        return match($purpose) {
            'exit_exam' => 'Exit Exam',
            'entrance_exam' => 'Entrance Exam',
            'mid_exam' => 'Mid Exam',
            'final_exam' => 'Final Exam',
            'other' => 'Other',
            default => ucfirst(str_replace('_', ' ', $purpose)),
        };
    }
    
    private function getStatusLabel($status): string
    {
        return match($status) {
            'active' => 'Active',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'paused' => 'Paused',
            default => ucfirst($status),
        };
    }
}
