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
final class SearchUsersTool extends Tool
{
    /**
     * The tool's name.
     */
    protected string $name = 'search-users';

    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Search for users by name or email using fuzzy matching.
        Returns matching users sorted by relevance.
    MARKDOWN;

    /**
     * Get the tool's input schema.
     *
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()
                ->description('Search query to match against name or email')
                ->required(),
            'limit' => $schema->integer()
                ->description('Maximum number of results to return (default: 10, max: 50)'),
            'search_in' => $schema->string()
                ->description('Where to search: "all" (default), "name", or "email"'),
        ];
    }

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $query = mb_trim((string) $request->get('query'));
        $limit = min(50, max(1, (int) ($request->get('limit') ?? 10)));
        $searchIn = (string) ($request->get('search_in') ?? 'all');

        if ($query === '') {
            return Response::error('Search query cannot be empty.');
        }

        $searchQuery = User::query();

        match ($searchIn) {
            'name' => $searchQuery->where('name', 'LIKE', "%{$query}%"),
            'email' => $searchQuery->where('email', 'LIKE', "%{$query}%"),
            default => $searchQuery->where(function ($q) use ($query): void {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('email', 'LIKE', "%{$query}%");
            }),
        };

        $users = $searchQuery->limit($limit)->get();

        $results = $users->map(fn (User $user): array => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'email_verified' => $user->hasVerifiedEmail(),
            'avatar' => $user->avatar,
            'match_type' => $this->determineMatchType($user, $query),
        ])->values()->all();

        return Response::json([
            'query' => $query,
            'search_in' => $searchIn,
            'total_results' => count($results),
            'users' => $results,
        ]);
    }

    /**
     * Determine how the user matched the query.
     */
    private function determineMatchType(User $user, string $query): string
    {
        $query = mb_strtolower($query);
        $nameMatch = str_contains(mb_strtolower($user->name), $query);
        $emailMatch = str_contains(mb_strtolower($user->email), $query);

        if ($nameMatch && $emailMatch) {
            return 'both';
        }

        if ($nameMatch) {
            return 'name';
        }

        return 'email';
    }
}

