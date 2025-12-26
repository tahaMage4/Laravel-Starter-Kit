<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\User;

final readonly class CreateTokenService
{
    public function __invoke(User $user, string $deviceName = 'api'): string
    {
        return $this->generateToken($user, $deviceName);
    }

    private function generateToken(User $user, string $deviceName): string
    {
        return $user->createToken($deviceName)->plainTextToken;
    }
}
