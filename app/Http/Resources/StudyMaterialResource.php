<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyMaterialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'parent_material_id' => $this->parent_material_id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'material_type' => $this->material_type,
            'youtube_id' => $this->youtube_id,
            'file_path' => $this->file_path,
            'material_url' => $this->material_url,
            'original_filename' => $this->original_filename,
            'file_extension' => $this->file_extension,
            'file_size' => $this->file_size,
            'video_duration' => $this->video_duration,
            'department_id' => $this->department_id,
            'course_id' => $this->course_id,
            'chapter_id' => $this->chapter_id,
            'topic_id' => $this->topic_id,
            'sub_topic_id' => $this->sub_topic_id,
            'content' => $this->content,
            'lesson_blocks' => $this->lesson_blocks,
            'extracted_content' => $this->when($this->extracted_content, $this->extracted_content),
            'cleaned_content' => $this->when($this->cleaned_content, $this->cleaned_content),
            'content_indexed' => $this->content_indexed,
            'indexed_at' => $this->indexed_at,
            'created_by' => $this->created_by,
            'is_active' => $this->is_active,
            'download_count' => $this->download_count,
            'view_count' => $this->view_count,
            'total_study_time' => $this->total_study_time,
            'rating' => $this->rating,
            'is_recommended' => $this->is_recommended,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Relationships
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'course' => new CourseResource($this->whenLoaded('course')),
            'chapter' => new ChapterResource($this->whenLoaded('chapter')),
            'topic' => new TopicResource($this->whenLoaded('topic')),
            'sub_topic' => new SubTopicResource($this->whenLoaded('subTopic')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'child_materials' => StudyMaterialResource::collection($this->whenLoaded('childMaterials')),
        ];
    }
}
