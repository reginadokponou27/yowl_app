<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Return the authenticated user's profile.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|\App\Models\User
     */
    public function show(Request $request)
    {
        return $request->user();
    }

    /**
     * Update the authenticated user's profile.
     *
     * Email changes will reset email verification and trigger a new verification email.
     *
     * @param ProfileRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(ProfileRequest $request)
    {
        $user = $request->user();
        $validatedData = $request->validated();

        $user->fill(Arr::except($validatedData, 'email'));

        if(array_key_exists('email', $validatedData) && $user->email !== $validatedData['email'])
        {
            $user->email = $validatedData['email'];
            $user->email_verified_at = null;
            $user->sendEmailVerificationNotification();
        }

        $user->save();

        return response()->json($user);
    }

    /**
     * Delete the authenticated user's account after password confirmation.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request) {
        $user = $request->user();
        $request->validate(['password' => 'required']);

        if(!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Incorrect password'], 403);
        }

        $user->delete();
        return response()->noContent();
    }

    /**
     * Change a user's role.
     *
     * Only administrators may perform this action. Admins cannot demote themselves.
     *
     * @param Request $request
     * @param int $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function changeUserRole(Request $request, $userId) {
        // Validate that the new role is provided and valid
        $request->validate([
            'role' => 'required|in:user,moderator,admin'
        ]);

        $user = User::findOrFail($userId);
        $currentUser = $request->user();
        $newRole = $request->input('role');

        // Only admins can change roles (this is already protected by the can:manage-users gate)
        if ($currentUser->role !== 'admin') {
            return response()->json([
                'message' => 'Only administrators can modify roles'
            ], 403);
        }

        // Prevent admin from demoting themselves
        if ($user->id === $currentUser->id && $newRole !== 'admin') {
            return response()->json([
                'message' => 'You cannot modify your own administrator role'
            ], 403);
        }

        $oldRole = $user->role;
        $user->role = $newRole;
        $user->save();

        $roleMessages = [
            'user' => 'standard user',
            'moderator' => 'moderator',
            'admin' => 'administrator'
        ];

        return response()->json([
            'message' => "Role successfully modified: {$user->pseudo} is now {$roleMessages[$newRole]}",
            'user' => $user,
            'old_role' => $oldRole,
            'new_role' => $newRole
        ]);
    }


}
