<?php

declare(strict_types=1);

namespace App\DTOs\User;

use Illuminate\Http\Request;

final class LoginUserDTO
{
    private function __construct(
        private string $email,
        private string $password,
        private bool $remember = false,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            email: $request->string('email')->toString(),
            password: $request->string('password')->toString(),
            remember: $request->boolean('remember', false),
        );
    }

    public static function create(string $email, string $password, bool $remember = false): self
    {
        return new self($email, $password, $remember);
    }

    public function withEmail(string $email): self
    {
        $clone = clone $this;
        $clone->email = $email;

        return $clone;
    }

    public function withPassword(string $password): self
    {
        $clone = clone $this;
        $clone->password = $password;

        return $clone;
    }

    public function withRemember(bool $remember = true): self
    {
        $clone = clone $this;
        $clone->remember = $remember;

        return $clone;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function password(): string
    {
        return $this->password;
    }

    public function remember(): bool
    {
        return $this->remember;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'remember' => $this->remember,
        ];
    }
}
