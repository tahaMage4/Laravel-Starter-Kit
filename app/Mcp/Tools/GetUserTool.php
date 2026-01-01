<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
final class GetUserTool extends Tool
{
    /**
     * The tool's name.
     */
    protected string $name = 'get-user';

    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Get detailed information about a specific user by ID or email.
        Returns full user profile excluding sensitive fields.
    MARKDOWN;

    /**
     * Get the tool's input schema.
     *
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()
                ->description('The user ID to retrieve'),
            'email' => $schema->string()
                ->description('The user email to retrieve (alternative to ID)'),
        ];
    }

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $id = $request->get('id');
        $email = $request->get('email');

        if ($id === null && $email === null) {
            return Response::error('Either "id" or "email" parameter is required.');
        }

        $user = $id !== null
            ? User::query()->find((int) $id)
            : User::query()->where('email', (string) $email)->first();

        if (! $user instanceof User) {
            return Response::error('User not found.');
        }

        return Response::json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified' => $user->hasVerifiedEmail(),
                'email_verified_at' => $user->email_verified_at?->toIso8601String(),
                'has_social_login' => $user->provider !== null,
                'provider' => $user->provider,
                'avatar' => $user->avatar,
                'created_at' => $user->created_at->toIso8601String(),
                'updated_at' => $user->updated_at->toIso8601String(),
                'account_age_days' => (int) $user->created_at->diffInDays(now()),
            ],
        ]);
    }
}

