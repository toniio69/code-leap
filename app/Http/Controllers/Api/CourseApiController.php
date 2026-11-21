<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class CourseApiController extends Controller
{
    /**
     * List courses (optionally filter by type=free|premium).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Course::class);

        $type = $request->query('type');

        $courses = Course::with('instructor')
            ->withCount(['students', 'materials', 'lessons'])
            ->when($type === 'free', fn ($q) => $q->where('price', 0))
            ->when($type === 'premium', fn ($q) => $q->where('price', '>', 0))
            ->latest()
            ->get();

        return CourseResource::collection($courses);
    }

    /**
     * Show a single course with its materials and lessons.
     */
    public function show(Course $course): CourseResource
    {
        $this->authorize('view', $course);

        $course->load([
            'instructor',
            'students',
            'materials',
            'lessons',
        ])->loadCount(['students', 'materials', 'lessons']);

        return new CourseResource($course);
    }

    /**
     * Create a new course (instructor or admin).
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Course::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:draft,published,archived'],
            'language' => ['nullable', 'string', 'max:255'],
            'level' => ['nullable', 'in:beginner,intermediate,advanced'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('course-covers', 'public');
        }

        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(6);
        $validated['price'] = $validated['price'] ?? 0;

        $course = Course::create($validated);
        $course->load('instructor')->loadCount(['students', 'materials', 'lessons']);

        return response()->json([
            'message' => 'Course created successfully.',
            'course' => new CourseResource($course),
        ], 201);
    }

    /**
     * Update an existing course (owner instructor or admin).
     */
    public function update(Request $request, Course $course): JsonResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'price' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:draft,published,archived'],
            'language' => ['nullable', 'string', 'max:255'],
            'level' => ['nullable', 'in:beginner,intermediate,advanced'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('course-covers', 'public');
        }

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(6);
        }

        $course->update($validated);
        $course->load('instructor')->loadCount(['students', 'materials', 'lessons']);

        return response()->json([
            'message' => 'Course updated successfully.',
            'course' => new CourseResource($course),
        ]);
    }

    /**
     * Delete a course (owner instructor or admin).
     */
    public function destroy(Course $course): JsonResponse
    {
        $this->authorize('delete', $course);

        $course->delete();

        return response()->json([
            'message' => 'Course deleted successfully.',
        ]);
    }
}