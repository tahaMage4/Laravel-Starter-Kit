<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Actions\User\LoginUserAction;
use App\Actions\User\RegisterUserAction;
use App\Actions\User\VerifyEmailAction;
use App\DTOs\User\LoginUserDTO;
use App\DTOs\User\RegisterUserDTO;
use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\RegisterRequest;
use App\Models\User;
use App\Services\Auth\SendVerificationEmailService;
use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final readonly class AuthController
{
    public function __construct(
        private RegisterUserAction $registerUserAction,
        private LoginUserAction $loginUserAction,
        private VerifyEmailAction $verifyEmailAction,
        private SendVerificationEmailService $sendVerificationEmailService,
    ) {}

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $dto = RegisterUserDTO::fromRequest($request);
        $user = $this->registerUserAction->execute($dto);

        Auth::login($user);

        return redirect()->intended('/dashboard')
            ->with('success', 'Registration successful! Please verify your email address.');
    }

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $dto = LoginUserDTO::fromRequest($request);
        $this->loginUserAction->execute($dto);

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function showVerificationNotice(): View
    {
        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($this->verifyEmailAction->execute($user)) {
            event(new Verified($user));
        }

        return redirect('/dashboard')
            ->with('success', 'Email verified successfully!');
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect('/dashboard');
        }

        ($this->sendVerificationEmailService)($user);

        return back()
            ->with('success', 'Verification link sent!');
    }
}
