<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Actions\User\SocialLoginAction;
use App\DTOs\User\SocialUserDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Contracts\User;
use Laravel\Socialite\Facades\Socialite;

final readonly class SocialAuthController
{
    public function __construct(
        private SocialLoginAction $socialLoginAction,
    ) {}

    public function redirect(string $provider): RedirectResponse
    {
        $this->validateProvider($provider);

        /** @var RedirectResponse $response */
        $response = Socialite::driver($provider)->redirect();

        return $response;
    }

    public function callback(string $provider): RedirectResponse
    {
        $this->validateProvider($provider);

        /** @var User $socialiteUser */
        $socialiteUser = Socialite::driver($provider)->user();

        $dto = SocialUserDTO::fromSocialiteUser($provider, $socialiteUser);
        $user = $this->socialLoginAction->execute($dto);

        Auth::login($user);

        return redirect()->intended('/dashboard')
            ->with('success', 'Successfully logged in with '.$provider.'!');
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
