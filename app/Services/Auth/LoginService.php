<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\DTOs\User\LoginUserDTO;
use App\Models\User;
use App\Repositories\User\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final readonly class LoginService
{
    public function __construct(
        private UserRepository $userRepository,
    ) {}

    public function __invoke(LoginUserDTO $dto): User
    {
        $user = $this->findUser($dto->email());
        $this->validateCredentials($user, $dto->password());

        /** @var User $user */
        $this->validateEmailVerification($user);
        $this->authenticateUser($user, $dto->remember());

        return $user;
    }

    private function findUser(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }

    private function validateCredentials(?User $user, string $password): void
    {
        if (! $user || ! Hash::check($password, $user->password ?? '')) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }
    }

    private function validateEmailVerification(User $user): void
    {
        if (! $user->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'email' => ['Please verify your email address before logging in.'],
            ]);
        }
    }

    private function authenticateUser(User $user, bool $remember): void
    {
        Auth::login($user, $remember);
    }
}
