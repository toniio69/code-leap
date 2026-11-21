<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EnrollmentResource;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnrollmentApiController extends Controller
{
    /**
     * Enroll the current student in a course.
     * Prevents duplicate enrollments via the unique (user_id, course_id) constraint.
     */
    public function store(Request $request, Course $course): JsonResponse
    {
        $user = $request->user();

        abort_unless($user->hasRole('student'), 403, 'Only students can enroll in courses.');

        $alreadyEnrolled = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($alreadyEnrolled) {
            return response()->json([
                'message' => 'You are already enrolled in this course.',
                'enrollment' => new EnrollmentResource(
                    Enrollment::where('user_id', $user->id)
                        ->where('course_id', $course->id)
                        ->first()
                ),
            ], 409);
        }

        $enrollment = Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'completed' => false,
        ]);

        return response()->json([
            'message' => 'You have successfully enrolled in this course.',
            'enrollment' => new EnrollmentResource($enrollment),
        ], 201);
    }

    /**
     * List the current user's enrollments.
     */
    public function index(Request $request): JsonResponse
    {
        $enrollments = Enrollment::with('course')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'enrollments' => EnrollmentResource::collection($enrollments),
        ]);
    }
}