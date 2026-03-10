<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FeedbackResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'exam_id' => $this->exam_id,
            'question_id' => $this->question_id,
            'feedback_type' => $this->feedback_type,
            'title' => $this->title,
            'description' => $this->description,
            'severity' => $this->severity,
            'status' => $this->status,
            'rating' => $this->rating,
            'admin_notes' => $this->admin_notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Include relationships when loaded
            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                    'role' => $this->user->role,
                    'telegram_username' => $this->user->telegram_username,
                ];
            }),
            
            'exam' => $this->whenLoaded('exam', function () {
                return [
                    'id' => $this->exam->id,
                    'exam_title' => $this->exam->exam_title,
                    'exam_type' => $this->exam->exam_type,
                    'category_id' => $this->exam->category_id,
                    'total_time' => $this->exam->total_time,
                    'created_by' => $this->exam->created_by,
                ];
            }),
            
            'question' => $this->whenLoaded('question', function () {
                return [
                    'id' => $this->question->id,
                    'question_text' => $this->question->question_text,
                    'question_type' => $this->question->question_type,
                    'topic_id' => $this->question->topic_id,
                    'difficulty_level' => $this->question->difficulty_level,
                ];
            }),
            
            // Computed properties
            'is_critical' => $this->severity === 'critical',
            'is_high_priority' => in_array($this->severity, ['high', 'critical']),
            'is_pending' => $this->status === 'pending',
            'is_in_progress' => $this->status === 'in_progress',
            'is_resolved' => $this->status === 'resolved',
            'is_rejected' => $this->status === 'rejected',
            'has_rating' => $this->rating !== null,
            'has_admin_notes' => !empty($this->admin_notes),
            'is_positive' => $this->feedback_type === 'compliment',
            'is_negative' => in_array($this->feedback_type, ['bug_report', 'complaint']),
            'is_neutral' => in_array($this->feedback_type, ['suggestion', 'general']),
            'feedback_type_label' => $this->getFeedbackTypeLabel(),
            'severity_label' => $this->getSeverityLabel(),
            'status_label' => $this->getStatusLabel(),
            'rating_stars' => $this->when($this->rating, $this->getRatingStars()),
            'urgency_level' => $this->getUrgencyLevel(),
            'priority_score' => $this->getPriorityScore(),
            'resolution_time' => $this->getResolutionTime(),
            
            // Additional metadata for different contexts
            'summary' => $this->when($request->routeIs('feedback.index'), function () {
                return [
                    'id' => $this->id,
                    'title' => $this->title,
                    'type' => $this->feedback_type,
                    'status' => $this->status,
                    'severity' => $this->severity,
                    'priority' => $this->getUrgencyLevel(),
                    'created_at' => $this->created_at,
                    'days_open' => $this->getDaysOpen(),
                ];
            }),
            
            'detailed' => $this->when($request->routeIs('feedback.show'), function () {
                return [
                    'full_description' => $this->description,
                    'admin_notes' => $this->admin_notes,
                    'user_info' => $this->whenLoaded('user'),
                    'related_exam' => $this->whenLoaded('exam'),
                    'related_question' => $this->whenLoaded('question'),
                    'workflow_info' => [
                        'status' => $this->status,
                        'status_label' => $this->getStatusLabel(),
                        'severity' => $this->severity,
                        'severity_label' => $this->getSeverityLabel(),
                        'urgency' => $this->getUrgencyLevel(),
                        'priority_score' => $this->getPriorityScore(),
                    ],
                    'rating_info' => $this->when($this->rating, function () {
                        return [
                            'rating' => $this->rating,
                            'stars' => $this->getRatingStars(),
                            'rating_label' => $this->getRatingLabel(),
                        ];
                    }),
                ];
            }),
            
            'dashboard' => $this->when($request->routeIs('feedback.dashboard'), function () {
                return [
                    'id' => $this->id,
                    'title' => substr($this->title, 0, 50) . (strlen($this->title) > 50 ? '...' : ''),
                    'type' => $this->feedback_type,
                    'type_label' => $this->getFeedbackTypeLabel(),
                    'status' => $this->status,
                    'status_label' => $this->getStatusLabel(),
                    'severity' => $this->severity,
                    'severity_label' => $this->getSeverityLabel(),
                    'urgency' => $this->getUrgencyLevel(),
                    'priority_score' => $this->getPriorityScore(),
                    'user_name' => $this->whenLoaded('user', function () {
                        return $this->user->name;
                    }),
                    'created_at' => $this->created_at,
                    'days_open' => $this->getDaysOpen(),
                    'needs_attention' => $this->needsAttention(),
                ];
            }),
            
            'management' => $this->when($request->routeIs('feedback.search') || $request->routeIs('feedback.statistics'), function () {
                return [
                    'id' => $this->id,
                    'title' => $this->title,
                    'type' => $this->feedback_type,
                    'type_label' => $this->getFeedbackTypeLabel(),
                    'status' => $this->status,
                    'status_label' => $this->getStatusLabel(),
                    'severity' => $this->severity,
                    'severity_label' => $this->getSeverityLabel(),
                    'rating' => $this->rating,
                    'has_admin_notes' => !empty($this->admin_notes),
                    'user_info' => $this->whenLoaded('user', function () {
                        return [
                            'name' => $this->user->name,
                            'email' => $this->user->email,
                            'role' => $this->user->role,
                        ];
                    }),
                    'context_info' => [
                        'has_exam' => !empty($this->exam_id),
                        'has_question' => !empty($this->question_id),
                        'exam_title' => $this->whenLoaded('exam', function () {
                            return $this->exam->exam_title;
                        }),
                    ],
                    'analytics' => [
                        'priority_score' => $this->getPriorityScore(),
                        'urgency_level' => $this->getUrgencyLevel(),
                        'days_open' => $this->getDaysOpen(),
                        'resolution_time' => $this->getResolutionTime(),
                    ],
                ];
            }),
        ];
    }
    
    /**
     * Get human-readable feedback type label.
     *
     * @return string
     */
    private function getFeedbackTypeLabel()
    {
        $labels = [
            'bug_report' => 'Bug Report',
            'suggestion' => 'Suggestion',
            'complaint' => 'Complaint',
            'compliment' => 'Compliment',
            'general' => 'General Feedback',
        ];
        
        return $labels[$this->feedback_type] ?? 'Unknown';
    }
    
    /**
     * Get human-readable severity label.
     *
     * @return string
     */
    private function getSeverityLabel()
    {
        $labels = [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'critical' => 'Critical',
        ];
        
        return $labels[$this->severity] ?? 'Not Set';
    }
    
    /**
     * Get human-readable status label.
     *
     * @return string
     */
    private function getStatusLabel()
    {
        $labels = [
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
            'rejected' => 'Rejected',
        ];
        
        return $labels[$this->status] ?? 'Unknown';
    }
    
    /**
     * Get rating stars representation.
     *
     * @return array
     */
    private function getRatingStars()
    {
        if (!$this->rating) {
            return [];
        }
        
        $stars = [];
        for ($i = 1; $i <= 5; $i++) {
            $stars[] = [
                'star' => $i,
                'filled' => $i <= $this->rating,
            ];
        }
        
        return $stars;
    }
    
    /**
     * Get urgency level based on severity and status.
     *
     * @return string
     */
    private function getUrgencyLevel()
    {
        if ($this->severity === 'critical' && $this->status === 'pending') {
            return 'urgent';
        } elseif ($this->severity === 'high' && in_array($this->status, ['pending', 'in_progress'])) {
            return 'high';
        } elseif ($this->severity === 'medium' && $this->status === 'pending') {
            return 'medium';
        } else {
            return 'low';
        }
    }
    
    /**
     * Get priority score for sorting and analytics.
     *
     * @return int
     */
    private function getPriorityScore()
    {
        $severityScores = [
            'critical' => 4,
            'high' => 3,
            'medium' => 2,
            'low' => 1,
        ];
        
        $statusScores = [
            'pending' => 3,
            'in_progress' => 2,
            'resolved' => 1,
            'rejected' => 0,
        ];
        
        $severityScore = $severityScores[$this->severity] ?? 1;
        $statusScore = $statusScores[$this->status] ?? 1;
        
        return ($severityScore * 10) + $statusScore;
    }
    
    /**
     * Get resolution time in days.
     *
     * @return int|null
     */
    private function getResolutionTime()
    {
        if ($this->status !== 'resolved') {
            return null;
        }
        
        return $this->created_at->diffInDays($this->updated_at);
    }
    
    /**
     * Get days open (if not resolved).
     *
     * @return int
     */
    private function getDaysOpen()
    {
        return $this->created_at->diffInDays(now());
    }
    
    /**
     * Get rating label.
     *
     * @return string
     */
    private function getRatingLabel()
    {
        if (!$this->rating) {
            return 'No Rating';
        }
        
        $labels = [
            1 => 'Very Poor',
            2 => 'Poor',
            3 => 'Average',
            4 => 'Good',
            5 => 'Excellent',
        ];
        
        return $labels[$this->rating] ?? 'Unknown';
    }
    
    /**
     * Check if feedback needs attention.
     *
     * @return bool
     */
    private function needsAttention()
    {
        return in_array($this->severity, ['critical', 'high']) && 
               in_array($this->status, ['pending', 'in_progress']);
    }
}
