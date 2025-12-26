<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\DTOs\User\SocialUserDTO;
use App\Models\User;
use App\Repositories\User\UserRepository;

final readonly class HandleSocialCallbackService
{
    public function __construct(
        private UserRepository $userRepository,
    ) {}

    public function __invoke(SocialUserDTO $dto): User
    {
        return $this->findOrCreateSocialUser($dto);
    }

    private function findOrCreateSocialUser(SocialUserDTO $dto): User
    {
        return $this->userRepository->updateOrCreateSocialUser($dto);
    }
}
