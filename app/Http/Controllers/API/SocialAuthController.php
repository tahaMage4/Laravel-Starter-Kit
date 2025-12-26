<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use App\Actions\User\SocialLoginAction;
use App\DTOs\User\SocialUserDTO;
use App\Services\Auth\CreateTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\AbstractProvider;

final readonly class SocialAuthController
{
    public function __construct(
        private SocialLoginAction $socialLoginAction,
        private CreateTokenService $createTokenService,
    ) {}

    public function redirect(string $provider): JsonResponse
    {
        $this->validateProvider($provider);

        /** @var AbstractProvider $driver */
        $driver = Socialite::driver($provider);
        $redirectUrl = $driver->stateless()->redirect()->getTargetUrl();

        return response()->json([
            'redirect_url' => $redirectUrl,
        ]);
    }

    public function callback(string $provider): JsonResponse
    {
        $this->validateProvider($provider);

        /** @var AbstractProvider $driver */
        $driver = Socialite::driver($provider);
        $socialiteUser = $driver->stateless()->user();

        $dto = SocialUserDTO::fromSocialiteUser($provider, $socialiteUser);
        $user = $this->socialLoginAction->execute($dto);
        $token = ($this->createTokenService)($user);

        return response()->json([
            'message' => 'Social login successful.',
            'user' => $user,
            'token' => $token,
        ]);
    }

    private function validateProvider(string $provider): void
    {
        $allowedProviders = ['google', 'facebook', 'slack'];

        if (! in_array($provider, $allowedProviders, true)) {
            throw ValidationException::withMessages([
                'provider' => ['Invalid social provider.'],
            ]);
        }
    }
}
