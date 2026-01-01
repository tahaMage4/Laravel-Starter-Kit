<?php

declare(strict_types=1);

namespace App\Mcp\Resources;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Resource;

final class UserSchemaResource extends Resource
{
    /**
     * The resource's name.
     */
    protected string $name = 'user-schema';

    /**
     * The resource's URI.
     */
    protected string $uri = 'file://resources/user-schema';

    /**
     * The resource's MIME type.
     */
    protected string $mimeType = 'application/json';

    /**
     * The resource's description.
     */
    protected string $description = <<<'MARKDOWN'
        JSON schema describing the User model structure.
        Includes field definitions, types, and validation rules.
    MARKDOWN;

    /**
     * Handle the resource request.
     */
    public function handle(Request $request): Response
    {
        return Response::json($this->getSchema());
    }

    /**
     * Get the user schema definition.
     *
     * @return array<string, mixed>
     */
    private function getSchema(): array
    {
        return [
            '$schema' => 'https://json-schema.org/draft/2020-12/schema',
            'title' => 'User',
            'description' => 'A user account in the Laravel application',
            'type' => 'object',
            'properties' => [
                'id' => [
                    'type' => 'integer',
                    'description' => 'Unique identifier for the user',
                    'readOnly' => true,
                ],
                'name' => [
                    'type' => 'string',
                    'description' => 'User\'s display name',
                    'maxLength' => 255,
                    'examples' => ['John Doe', 'Jane Smith'],
                ],
                'email' => [
                    'type' => 'string',
                    'format' => 'email',
                    'description' => 'User\'s email address (unique)',
                    'maxLength' => 255,
                    'examples' => ['user@example.com'],
                ],
                'email_verified_at' => [
                    'type' => ['string', 'null'],
                    'format' => 'date-time',
                    'description' => 'Timestamp when email was verified',
                    'readOnly' => true,
                ],
                'password' => [
                    'type' => 'string',
                    'description' => 'User password (write-only, hashed in storage)',
                    'minLength' => 8,
                    'writeOnly' => true,
                ],
                'provider' => [
                    'type' => ['string', 'null'],
                    'description' => 'OAuth provider name for social login',
                    'enum' => ['google', 'github', 'facebook', null],
                ],
                'provider_id' => [
                    'type' => ['string', 'null'],
                    'description' => 'External ID from OAuth provider',
                    'readOnly' => true,
                ],
                'avatar' => [
                    'type' => ['string', 'null'],
                    'format' => 'uri',
                    'description' => 'URL to user\'s profile picture',
                ],
                'created_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                    'description' => 'Account creation timestamp',
                    'readOnly' => true,
                ],
                'updated_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                    'description' => 'Last update timestamp',
                    'readOnly' => true,
                ],
            ],
            'required' => ['name', 'email'],
            'additionalProperties' => false,
            'examples' => [
                [
                    'id' => 1,
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                    'email_verified_at' => '2024-01-15T10:30:00Z',
                    'provider' => null,
                    'provider_id' => null,
                    'avatar' => null,
                    'created_at' => '2024-01-01T00:00:00Z',
                    'updated_at' => '2024-01-15T10:30:00Z',
                ],
                [
                    'id' => 2,
                    'name' => 'Jane Smith',
                    'email' => 'jane@example.com',
                    'email_verified_at' => '2024-02-01T14:00:00Z',
                    'provider' => 'google',
                    'provider_id' => '123456789',
                    'avatar' => 'https://lh3.googleusercontent.com/a/example',
                    'created_at' => '2024-02-01T14:00:00Z',
                    'updated_at' => '2024-02-01T14:00:00Z',
                ],
            ],
            'validation_rules' => [
                'create' => [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users|max:255',
                    'password' => 'required|string|min:8',
                ],
                'update' => [
                    'name' => 'sometimes|string|max:255',
                    'email' => 'sometimes|email|unique:users,email,{id}|max:255',
                ],
            ],
        ];
    }
}

