<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() {
        return User::all();
    }

    public function show(User $user) {
        return $user;
    }

    public function suspend(User $user)
    {
        if($user->suspended_at) {
            $user->suspended_at = null;
            $message = "User successfully reactivated";
        } else {
            $user->suspended_at = now();
            $message = "User successfully suspended";
        }

        $user->save();
        return response()->json(['message' => $message, 'user' => $user]);
    }

    public function destroy(User $user) {
        // if($user->id === auth()->id()) {
        //     return response()->json(['message' => 'You cannot delete yourself.', 403]);
        // }

        $user->delete();
        return response()->noContent(); // 204 status code
    }

    public function getSuspendedUsers() {
        $suspendedUsers = User::whereNotNull('suspended_at')->get();
        return response()->json($suspendedUsers);
    }

    public function getNotSuspendedUsers() {
        $notSuspendedUsers = User::whereNull('suspended_at')->get();
        return response()->json($notSuspendedUsers);
    }
}
