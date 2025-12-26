<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use App\Services\Auth\MarkedUserVerifyService;

final readonly class VerifyEmailAction
{
    public function __construct(
        private MarkedUserVerifyService $verifyEmailService,
    ) {}

    public function execute(User $user): bool
    {
        return ($this->verifyEmailService)($user);
    }
}
