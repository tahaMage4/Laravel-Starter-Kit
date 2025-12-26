<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\DTOs\User\SocialUserDTO;
use App\Models\User;
use App\Services\Auth\HandleSocialCallbackService;

final readonly class SocialLoginAction
{
    public function __construct(
        private HandleSocialCallbackService $handleSocialCallbackService,
    ) {}

    public function execute(SocialUserDTO $dto): User
    {
        return ($this->handleSocialCallbackService)($dto);
    }
}
