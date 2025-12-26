<?php

declare(strict_types=1);

namespace App\Repositories\User;

use App\DTOs\User\SocialUserDTO;
use App\Models\User;

final readonly class UserRepository
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): User
    {
        /** @var User $result */
        $result = User::query()->create($data);

        return $result;
    }

    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    public function findBySocialProvider(string $provider, string $providerId): ?User
    {
        return User::query()->where('provider', $provider)
            ->where('provider_id', $providerId)
            ->first();
    }

    public function updateOrCreateSocialUser(SocialUserDTO $dto): User
    {
        $user = $this->findBySocialProvider($dto->provider(), $dto->providerId());

        if ($user instanceof User) {
            return $user;
        }

        $existingUser = $this->findByEmail($dto->email());

        if ($existingUser instanceof User) {
            $existingUser->update([
                'provider' => $dto->provider(),
                'provider_id' => $dto->providerId(),
                'avatar' => $dto->avatar(),
            ]);

            if (! $existingUser->hasVerifiedEmail()) {
                $existingUser->markEmailAsVerified();
            }

            return $existingUser;
        }

        return User::query()->create([
            'name' => $dto->name(),
            'email' => $dto->email(),
            'provider' => $dto->provider(),
            'provider_id' => $dto->providerId(),
            'avatar' => $dto->avatar(),
            'email_verified_at' => now(),
        ]);
    }

    public function markEmailAsVerified(User $user): bool
    {
        if ($user->hasVerifiedEmail()) {
            return false;
        }

        return $user->markEmailAsVerified();
    }
}
