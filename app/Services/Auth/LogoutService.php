<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\User;

final readonly class LogoutService
{
    public function __invoke(User $user): void
    {
        $this->revokeAllTokens($user);
    }

    private function revokeAllTokens(User $user): void
    {
        $user->tokens()->delete();
    }
}
