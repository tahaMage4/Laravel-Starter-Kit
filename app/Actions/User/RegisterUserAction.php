<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\DTOs\User\RegisterUserDTO;
use App\Models\User;
use App\Services\Auth\RegisterService;

final readonly class RegisterUserAction
{
    public function __construct(
        private RegisterService $registerService,
    ) {}

    public function execute(RegisterUserDTO $dto): User
    {
        return ($this->registerService)($dto);
    }
}
