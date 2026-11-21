<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseMaterialResource;
use App\Models\Course;
use App\Models\CourseMaterial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourseMaterialApiController extends Controller
{
    /**
     * List materials for a course.
     * Instructors/admins (owner) or enrolled students can view.
     */
    public function index(Request $request, Course $course): AnonymousResourceCollection
    {
        $this->authorize('viewContent', $course);

        $materials = $course->materials()->latest()->get();

        return CourseMaterialResource::collection($materials);
    }

    /**
     * Upload a new material (PDF/video/any file + optional cover image).
     * Restricted to the course owner (instructor) or admin.
     */
    public function store(Request $request, Course $course): JsonResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'max:51200'], // up to ~50MB
            'is_preview' => ['nullable', 'boolean'],
        ]);

        $file = $request->file('file');
        $path = $file->store('course-materials', 'public');

        $material = $course->materials()->create([
            'title' => $validated['title'],
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
            'is_preview' => $validated['is_preview'] ?? false,
        ]);

        return response()->json([
            'message' => 'Material uploaded successfully.',
            'material' => new CourseMaterialResource($material),
        ], 201);
    }

    /**
     * Delete a material (course owner or admin).
     */
    public function destroy(Request $request, Course $course, CourseMaterial $material): JsonResponse
    {
        $this->authorize('update', $course);

        abort_unless($material->course_id === $course->id, 404);

        $material->delete();

        return response()->json([
            'message' => 'Material deleted successfully.',
        ]);
    }
}