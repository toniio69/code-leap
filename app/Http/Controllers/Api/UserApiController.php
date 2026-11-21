<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserApiController extends Controller
{
    /**
     * List all users (admin only).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('manage-users');

        $users = User::query()->orderBy('name')->get();

        return UserResource::collection($users);
    }

    /**
     * Show a single user (admin only).
     */
    public function show(Request $request, User $user): JsonResponse
    {
        $this->authorize('manage-users');

        return response()->json([
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Update a user's role (admin only).
     */
    public function updateRole(Request $request, User $user): JsonResponse
    {
        $this->authorize('manage-users');

        $validated = $request->validate([
            'role' => ['required', 'in:admin,instructor,student'],
        ]);

        $user->update(['role' => $validated['role']]);
        $user->syncRoles([$validated['role']]);

        return response()->json([
            'message' => 'User role updated successfully.',
            'user' => new UserResource($user->fresh()),
        ]);
    }

    /**
     * Delete a user (admin only).
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        $this->authorize('manage-users');

        abort_if($user->id === $request->user()->id, 422, 'You cannot delete your own account.');

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully.',
        ]);
    }
}