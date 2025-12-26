<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\DTOs\User\RegisterUserDTO;
use App\Mail\User\UserVerificationMail;
use App\Models\User;
use App\Repositories\User\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

final readonly class RegisterService
{
    public function __construct(
        private UserRepository $userRepository,
    ) {}

    public function __invoke(RegisterUserDTO $dto): User
    {
        $user = $this->createUser($dto);
        $this->sendVerificationEmail($user);

        return $user;
    }

    private function createUser(RegisterUserDTO $dto): User
    {
        return $this->userRepository->create([
            'name' => $dto->name(),
            'email' => $dto->email(),
            'password' => Hash::make($dto->password()),
        ]);
    }

    private function sendVerificationEmail(User $user): void
    {
        if (! $user->hasVerifiedEmail()) {
            Mail::to($user->email)->queue(new UserVerificationMail($user));
        }
    }
}
