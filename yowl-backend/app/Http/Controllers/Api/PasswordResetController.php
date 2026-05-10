<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Mockery\Generator\StringManipulation\Pass\Pass;

class PasswordResetController extends Controller
{
    public function sendResetLink(ForgotPasswordRequest $request) {
        $status = Password::sendResetLink($request->validated());

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => 'Reset link sent.'])
            : response()->json(['message' => 'Unable to send the link.'], 422);
    }

    public function reset(ResetPasswordRequest $request) {
        $status = Password::reset($request->validated(), function ($user, $password) {
            $user->ForceFill([
                'password' => Hash::make($password)
            ])->save();
        });

        return $status === Password::PASSWORD_RESET
            ? response()->json(['message' => 'Password successfully reset.'])
            : response()->json(['message' => 'The token is invalid.'], 400);
    }
}
