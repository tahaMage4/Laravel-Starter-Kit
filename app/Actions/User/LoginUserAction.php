<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\DTOs\User\LoginUserDTO;
use App\Models\User;
use App\Services\Auth\LoginService;

final readonly class LoginUserAction
{
    public function __construct(
        private LoginService $loginService,
    ) {}

    public function execute(LoginUserDTO $dto): User
    {
        return ($this->loginService)($dto);
    }
}
