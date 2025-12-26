<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\User;
use App\Repositories\User\UserRepository;

final readonly class MarkedUserVerifyService
{
    public function __construct(
        private UserRepository $userRepository,
    ) {}

    public function __invoke(User $user): bool
    {
        return $this->markAsVerified($user);
    }

    private function markAsVerified(User $user): bool
    {
        return $this->userRepository->markEmailAsVerified($user);
    }
}
