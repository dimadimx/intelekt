<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends AppBaseController
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (empty($user) || !Hash::check($credentials['password'], $user->password)) {
            return $this->sendError('Invalid email or password.', 401);
        }

        $user->forceFill([
            'api_token' => Str::random(60),
        ])->save();

        return $this->sendResponse([
            'token' => $user->api_token,
            'token_type' => 'Bearer',
            'user' => $user->only(['id', 'name', 'email']),
        ], 'Logged in.');
    }

    public function logout(Request $request)
    {
        $request->user()->forceFill([
            'api_token' => null,
        ])->save();

        return $this->sendResponse(null, 'Logged out.');
    }

    public function user(Request $request)
    {
        return $this->sendResponse(
            $request->user()->only(['id', 'name', 'email']),
            'User retrieved.'
        );
    }
}
