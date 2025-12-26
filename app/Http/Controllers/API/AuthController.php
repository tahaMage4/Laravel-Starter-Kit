<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use App\Actions\User\LoginUserAction;
use App\Actions\User\RegisterUserAction;
use App\DTOs\User\LoginUserDTO;
use App\DTOs\User\RegisterUserDTO;
use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\RegisterRequest;
use App\Models\User;
use App\Services\Auth\CreateTokenService;
use App\Services\Auth\LogoutService;
use App\Services\Auth\SendVerificationEmailService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final readonly class AuthController
{
    public function __construct(
        private RegisterUserAction $registerUserAction,
        private LoginUserAction $loginUserAction,
        private CreateTokenService $createTokenService,
        private LogoutService $logoutService,
        private SendVerificationEmailService $sendVerificationEmailService,
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $dto = RegisterUserDTO::fromRequest($request);
        $user = $this->registerUserAction->execute($dto);
        $token = ($this->createTokenService)($user);

        return response()->json([
            'message' => 'Registration successful. Please check your email to verify your account.',
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $dto = LoginUserDTO::fromRequest($request);
        $user = $this->loginUserAction->execute($dto);
        $token = ($this->createTokenService)($user);

        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        ($this->logoutService)($user);

        return response()->json([
            'message' => 'Logout successful.',
        ]);
    }

    public function resendVerification(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email already verified.',
            ]);
        }

        ($this->sendVerificationEmailService)($user);

        return response()->json([
            'message' => 'Verification email sent.',
        ]);
    }
}
