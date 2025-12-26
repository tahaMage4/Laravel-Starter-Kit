<?php

declare(strict_types=1);

namespace App\DTOs\User;

use Laravel\Socialite\Contracts\User as SocialiteUser;

final class SocialUserDTO
{
    private function __construct(
        private string $provider,
        private string $providerId,
        private string $name,
        private string $email,
        private ?string $avatar = null,
    ) {}

    public static function fromSocialiteUser(string $provider, SocialiteUser $socialiteUser): self
    {
        return new self(
            provider: $provider,
            providerId: (string) $socialiteUser->getId(),
            name: (string) ($socialiteUser->getName() ?? $socialiteUser->getNickname() ?? 'User'),
            email: (string) $socialiteUser->getEmail(),
            avatar: $socialiteUser->getAvatar(),
        );
    }

    public static function create(
        string $provider,
        string $providerId,
        string $name,
        string $email,
        ?string $avatar = null
    ): self {
        return new self($provider, $providerId, $name, $email, $avatar);
    }

    public function withProvider(string $provider): self
    {
        $clone = clone $this;
        $clone->provider = $provider;

        return $clone;
    }

    public function withProviderId(string $providerId): self
    {
        $clone = clone $this;
        $clone->providerId = $providerId;

        return $clone;
    }

    public function withName(string $name): self
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    public function withEmail(string $email): self
    {
        $clone = clone $this;
        $clone->email = $email;

        return $clone;
    }

    public function withAvatar(?string $avatar): self
    {
        $clone = clone $this;
        $clone->avatar = $avatar;

        return $clone;
    }

    public function provider(): string
    {
        return $this->provider;
    }

    public function providerId(): string
    {
        return $this->providerId;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function avatar(): ?string
    {
        return $this->avatar;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'provider' => $this->provider,
            'provider_id' => $this->providerId,
            'name' => $this->name,
            'email' => $this->email,
            'avatar' => $this->avatar,
        ];
    }
}
