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
final class ListUsersTool extends Tool
{
    /**
     * The tool's name.
     */
    protected string $name = 'list-users';

    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        List all users in the system with optional pagination and filtering.
        Returns user information excluding sensitive fields like passwords.
    MARKDOWN;

    /**
     * Get the tool's input schema.
     *
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'page' => $schema->integer()
                ->description('Page number for pagination (default: 1)'),
            'per_page' => $schema->integer()
                ->description('Number of users per page (default: 15, max: 100)'),
            'verified_only' => $schema->boolean()
                ->description('Only return users with verified emails'),
            'unverified_only' => $schema->boolean()
                ->description('Only return users without verified emails'),
            'order_by' => $schema->string()
                ->description('Field to order by: "created_at", "name", "email" (default: created_at)'),
            'order_direction' => $schema->string()
                ->description('Order direction: "asc" or "desc" (default: desc)'),
        ];
    }

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $page = max(1, (int) ($request->get('page') ?? 1));
        $perPage = min(100, max(1, (int) ($request->get('per_page') ?? 15)));
        $verifiedOnly = (bool) $request->get('verified_only');
        $unverifiedOnly = (bool) $request->get('unverified_only');
        $orderBy = (string) ($request->get('order_by') ?? 'created_at');
        $orderDirection = (string) ($request->get('order_direction') ?? 'desc');

        $allowedOrderFields = ['created_at', 'name', 'email', 'updated_at'];
        if (! in_array($orderBy, $allowedOrderFields, true)) {
            $orderBy = 'created_at';
        }

        $orderDirection = in_array(mb_strtolower($orderDirection), ['asc', 'desc'], true)
            ? mb_strtolower($orderDirection)
            : 'desc';

        $query = User::query();

        if ($verifiedOnly) {
            $query->whereNotNull('email_verified_at');
        } elseif ($unverifiedOnly) {
            $query->whereNull('email_verified_at');
        }

        $query->orderBy($orderBy, $orderDirection);

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);

        $users = collect($paginator->items())->map(fn (User $user): array => $this->formatUser($user))->values()->all();

        return Response::json([
            'users' => $users,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
                'has_more' => $paginator->hasMorePages(),
            ],
        ]);
    }

    /**
     * Format user data for response.
     *
     * @return array<string, mixed>
     */
    private function formatUser(User $user): array
    {
        return [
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
        ];
    }
}

