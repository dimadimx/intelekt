<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Requests\LoginRequest;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends AppBaseController
{
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const LOGIN_DECAY_SECONDS = 60;

    /** @var UserRepository */
    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        $throttleKey = $this->throttleKey($request, $credentials['email']);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return $this->sendError(
                'Too many login attempts. Please try again in '.$seconds.' seconds.',
                429
            )->header('Retry-After', (string) $seconds);
        }

        $user = $this->userRepository->findByEmail($credentials['email']);

        if (empty($user) || !Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);

            return $this->sendError('Invalid email or password.', 401);
        }

        RateLimiter::clear($throttleKey);

        $user = $this->userRepository->updateApiToken($user, Str::random(60));

        return $this->sendResponse([
            'token' => $user->api_token,
            'token_type' => 'Bearer',
            'user' => $user->only(['id', 'name', 'email']),
        ], 'Logged in.');
    }

    public function logout(Request $request)
    {
        $this->userRepository->updateApiToken($request->user(), null);

        return $this->sendResponse(null, 'Logged out.');
    }

    public function user(Request $request)
    {
        return $this->sendResponse(
            $request->user()->only(['id', 'name', 'email']),
            'User retrieved.'
        );
    }

    private function throttleKey(Request $request, $email)
    {
        return 'api-login:'.Str::transliterate(Str::lower($email).'|'.$request->ip());
    }
}
