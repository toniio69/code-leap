<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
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
            'description' => $this->description,
            'user_id' => $this->user_id,
            'instructor' => $this->whenLoaded('instructor', fn () => new UserResource($this->instructor)),
            'cover_image' => $this->cover_image,
            'cover_image_url' => $this->cover_image
                ? asset('storage/'.$this->cover_image)
                : null,
            'status' => $this->status,
            'price' => (float) $this->price,
            'language' => $this->language,
            'level' => $this->level,
            'students_count' => $this->whenCounted('students'),
            'materials_count' => $this->whenCounted('materials'),
            'lessons_count' => $this->whenCounted('lessons'),
            'materials' => CourseMaterialResource::collection($this->whenLoaded('materials')),
            'lessons' => $this->whenLoaded('lessons', fn () => $this->lessons->map(fn ($lesson) => [
                'id' => $lesson->id,
                'course_id' => $lesson->course_id,
                'title' => $lesson->title,
                'content' => $lesson->content,
                'starter_code' => $lesson->starter_code,
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}