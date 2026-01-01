<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\DTOs\User\RegisterUserDTO;
use App\Services\Auth\RegisterService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Facades\Validator;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Throwable;

#[IsDestructive]
final class CreateUserTool extends Tool
{
    /**
     * The tool's name.
     */
    protected string $name = 'create-user';

    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Create a new user account in the system.
        Requires name, email, and password.
        Returns the created user information.
    MARKDOWN;

    public function __construct(
        private readonly RegisterService $registerService,
    ) {}

    /**
     * Get the tool's input schema.
     *
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()
                ->description('The user\'s full name')
                ->required(),
            'email' => $schema->string()
                ->description('The user\'s email address (must be unique)')
                ->required(),
            'password' => $schema->string()
                ->description('The user\'s password (min 8 characters)')
                ->required(),
            'send_verification_email' => $schema->boolean()
                ->description('Whether to send a verification email (default: true)'),
        ];
    }

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $name = mb_trim((string) $request->get('name'));
        $email = mb_trim((string) $request->get('email'));
        $password = (string) $request->get('password');
        $sendVerification = $request->get('send_verification_email') ?? true;

        // Validate input
        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            $errors = collect($validator->errors()->all())->join(', ');

            return Response::error("Validation failed: {$errors}");
        }

        try {
            $dto = RegisterUserDTO::create($name, $email, $password);
            $user = ($this->registerService)($dto);

            // The RegisterService handles sending verification email by default
            // If we don't want to send it, we'd need to mark as verified
            if (! $sendVerification) {
                $user->markEmailAsVerified();
            }

            return Response::json([
                'success' => true,
                'message' => 'User created successfully.',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'email_verified' => $user->hasVerifiedEmail(),
                    'created_at' => $user->created_at->toIso8601String(),
                ],
                'verification_email_sent' => $sendVerification && ! $user->hasVerifiedEmail(),
            ]);
        } catch (Throwable $e) {
            return Response::error("Failed to create user: {$e->getMessage()}");
        }
    }
}

