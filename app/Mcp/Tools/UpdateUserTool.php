<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Throwable;

#[IsIdempotent]
final class UpdateUserTool extends Tool
{
    /**
     * The tool's name.
     */
    protected string $name = 'update-user';

    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Update an existing user's information.
        Supports partial updates - only provided fields will be modified.
        Password changes are not supported through this tool for security.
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
                ->description('The user ID to update')
                ->required(),
            'name' => $schema->string()
                ->description('New name for the user'),
            'email' => $schema->string()
                ->description('New email for the user (must be unique)'),
            'mark_email_verified' => $schema->boolean()
                ->description('Mark the user\'s email as verified'),
        ];
    }

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $id = (int) $request->get('id');
        $name = $request->get('name');
        $email = $request->get('email');
        $markVerified = $request->get('mark_email_verified');

        $user = User::query()->find($id);

        if (! $user instanceof User) {
            return Response::error("User with ID {$id} not found.");
        }

        $updateData = [];

        if ($name !== null) {
            $updateData['name'] = mb_trim((string) $name);
        }

        if ($email !== null) {
            $updateData['email'] = mb_trim((string) $email);
        }

        if ($updateData !== []) {
            $validator = Validator::make($updateData, [
                'name' => ['sometimes', 'string', 'max:255'],
                'email' => [
                    'sometimes',
                    'string',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user->id),
                ],
            ]);

            if ($validator->fails()) {
                $errors = collect($validator->errors()->all())->join(', ');

                return Response::error("Validation failed: {$errors}");
            }
        }

        try {
            $changes = [];

            if (isset($updateData['name']) && $updateData['name'] !== $user->name) {
                $changes[] = 'name';
            }

            if (isset($updateData['email']) && $updateData['email'] !== $user->email) {
                $changes[] = 'email';
                // If email changes, reset verification
                $updateData['email_verified_at'] = null;
            }

            if ($updateData !== []) {
                $user->update($updateData);
            }

            if ($markVerified === true && ! $user->hasVerifiedEmail()) {
                $user->markEmailAsVerified();
                $changes[] = 'email_verified';
            }

            return Response::json([
                'success' => true,
                'message' => $changes !== [] ? 'User updated successfully.' : 'No changes made.',
                'changes' => $changes,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'email_verified' => $user->hasVerifiedEmail(),
                    'updated_at' => $user->updated_at->toIso8601String(),
                ],
            ]);
        } catch (Throwable $e) {
            return Response::error("Failed to update user: {$e->getMessage()}");
        }
    }
}

