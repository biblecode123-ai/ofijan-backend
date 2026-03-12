<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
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
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'excerpt' => $this->excerpt,
            'featured_image' => $this->featured_image,
            'status' => $this->status,
            'is_featured' => $this->is_featured,
            'published_at' => $this->published_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            // SEO
            'seo' => [
                'title' => $this->seo_title ?? $this->title,
                'description' => $this->seo_description ?? $this->excerpt,
                'keywords' => $this->seo_keywords,
            ],

            // Relationships
            'author' => $this->whenLoaded('author', function () {
                return [
                    'id' => $this->author->id,
                    'name' => $this->author->name,
                    'avatar' => $this->author->avatar,
                ];
            }),

            'categories' => $this->whenLoaded('categories', function () {
                return CategoryResource::collection($this->categories);
            }),

            'tags' => $this->whenLoaded('tags', function () {
                return TagResource::collection($this->tags);
            }),

            'media' => $this->whenLoaded('media', function () {
                return PostMediaResource::collection($this->media);
            }),

            // Counts
            'likes_count' => $this->likes_count ?? $this->likes()->count(),
            'comments_count' => $this->comments_count ?? $this->comments()->count(),

            // User interaction
            'is_liked' => $this->is_liked ?? false,

            // Share URLs
            'share_urls' => $this->share_urls ?? [],

            // URL
            'url' => route('blog.show', $this->slug),
        ];
    }
}
