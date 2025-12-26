<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use App\Services\Auth\VerifyEmailService;

final readonly class VerifyEmailAction
{
    public function __construct(
        private VerifyEmailService $verifyEmailService,
    ) {}

    public function execute(User $user): bool
    {
        return ($this->verifyEmailService)($user);
    }
}
