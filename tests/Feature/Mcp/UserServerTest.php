<?php

declare(strict_types=1);

use App\Mcp\Prompts\UserOnboardingPrompt;
use App\Mcp\Prompts\UserSupportPrompt;
use App\Mcp\Resources\UserGuidelinesResource;
use App\Mcp\Resources\UserSchemaResource;
use App\Mcp\Servers\UserServer;
use App\Mcp\Tools\CreateUserTool;
use App\Mcp\Tools\GetUserTool;
use App\Mcp\Tools\ListUsersTool;
use App\Mcp\Tools\SearchUsersTool;
use App\Mcp\Tools\UpdateUserTool;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can list users', function (): void {
    User::factory()->count(5)->create();

    UserServer::tool(ListUsersTool::class, [
        'page' => 1,
        'per_page' => 10,
    ])
        ->assertOk()
        ->assertSee(['users', 'pagination']);
});

it('can list users with verified filter', function (): void {
    User::factory()->count(3)->create();
    User::factory()->count(2)->unverified()->create();

    UserServer::tool(ListUsersTool::class, [
        'verified_only' => true,
    ])
        ->assertOk()
        ->assertSee('users');
});

it('can get user by id', function (): void {
    $user = User::factory()->create(['name' => 'Test User']);

    UserServer::tool(GetUserTool::class, [
        'id' => $user->id,
    ])
        ->assertOk()
        ->assertSee('Test User');
});

it('can get user by email', function (): void {
    $user = User::factory()->create(['email' => 'test@example.com']);

    UserServer::tool(GetUserTool::class, [
        'email' => 'test@example.com',
    ])
        ->assertOk()
        ->assertSee('test@example.com');
});

it('returns error for non-existent user', function (): void {
    UserServer::tool(GetUserTool::class, [
        'id' => 99999,
    ])
        ->assertHasErrors(['User not found']);
});

it('can search users by name', function (): void {
    User::factory()->create(['name' => 'John Doe']);
    User::factory()->create(['name' => 'Jane Smith']);

    UserServer::tool(SearchUsersTool::class, [
        'query' => 'John',
    ])
        ->assertOk()
        ->assertSee('John Doe')
        ->assertDontSee('Jane Smith');
});

it('can search users by email', function (): void {
    User::factory()->create(['email' => 'john@test.com']);
    User::factory()->create(['email' => 'jane@test.com']);

    UserServer::tool(SearchUsersTool::class, [
        'query' => 'john@',
        'search_in' => 'email',
    ])
        ->assertOk()
        ->assertSee('john@test.com');
});

it('can create a new user', function (): void {
    UserServer::tool(CreateUserTool::class, [
        'name' => 'New User',
        'email' => 'newuser@example.com',
        'password' => 'password123',
        'send_verification_email' => false,
    ])
        ->assertOk()
        ->assertSee(['success', 'New User', 'newuser@example.com']);

    expect(User::where('email', 'newuser@example.com')->exists())->toBeTrue();
});

it('validates user creation', function (): void {
    User::factory()->create(['email' => 'existing@example.com']);

    UserServer::tool(CreateUserTool::class, [
        'name' => 'Test',
        'email' => 'existing@example.com',
        'password' => 'password123',
    ])
        ->assertHasErrors(['email']);
});

it('can update user name', function (): void {
    $user = User::factory()->create(['name' => 'Old Name']);

    UserServer::tool(UpdateUserTool::class, [
        'id' => $user->id,
        'name' => 'New Name',
    ])
        ->assertOk()
        ->assertSee(['success', 'New Name']);

    expect($user->fresh()->name)->toBe('New Name');
});

it('can update user email', function (): void {
    $user = User::factory()->create(['email' => 'old@example.com']);

    UserServer::tool(UpdateUserTool::class, [
        'id' => $user->id,
        'email' => 'new@example.com',
    ])
        ->assertOk()
        ->assertSee(['success', 'new@example.com']);

    $freshUser = $user->fresh();
    expect($freshUser->email)->toBe('new@example.com')
        ->and($freshUser->email_verified_at)->toBeNull();
});

it('can mark email as verified', function (): void {
    $user = User::factory()->unverified()->create();

    expect($user->hasVerifiedEmail())->toBeFalse();

    UserServer::tool(UpdateUserTool::class, [
        'id' => $user->id,
        'mark_email_verified' => true,
    ])
        ->assertOk()
        ->assertSee('success');

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('can read user guidelines resource', function (): void {
    UserServer::resource(UserGuidelinesResource::class)
        ->assertOk()
        ->assertSee(['User Management Guidelines', 'Data Privacy', 'Security']);
});

it('can read user schema resource', function (): void {
    UserServer::resource(UserSchemaResource::class)
        ->assertOk()
        ->assertSee(['properties', 'email', 'name']);
});

it('can get user onboarding prompt', function (): void {
    UserServer::prompt(UserOnboardingPrompt::class, [
        'user_name' => 'John',
        'account_type' => 'standard',
        'features' => 'basic',
    ])
        ->assertOk()
        ->assertSee(['John', 'onboarding', 'Welcome']);
});

it('can get user support prompt', function (): void {
    UserServer::prompt(UserSupportPrompt::class, [
        'user_email' => 'help@example.com',
        'issue_type' => 'login',
        'issue_description' => 'Cannot log in',
    ])
        ->assertOk()
        ->assertSee(['login', 'help@example.com', 'Login Issues']);
});

it('responds to user MCP endpoint via HTTP', function (): void {
    $response = $this->postJson('/mcp/user', [
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'initialize',
        'params' => [
            'protocolVersion' => '2024-11-05',
            'capabilities' => [],
            'clientInfo' => [
                'name' => 'test-client',
                'version' => '1.0.0',
            ],
        ],
    ]);

    $response->assertSuccessful();

    $data = $response->json();
    expect($data['result']['serverInfo']['name'])->toBe('User Server');
});

it('can list user tools via HTTP', function (): void {
    $this->postJson('/mcp/user', [
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'initialize',
        'params' => [
            'protocolVersion' => '2024-11-05',
            'capabilities' => [],
            'clientInfo' => [
                'name' => 'test-client',
                'version' => '1.0.0',
            ],
        ],
    ]);

    $response = $this->postJson('/mcp/user', [
        'jsonrpc' => '2.0',
        'id' => 2,
        'method' => 'tools/list',
        'params' => [],
    ]);

    $response->assertSuccessful();

    $data = $response->json();
    $toolNames = collect($data['result']['tools'])->pluck('name')->toArray();

    expect($toolNames)
        ->toContain('list-users')
        ->toContain('get-user')
        ->toContain('search-users')
        ->toContain('create-user')
        ->toContain('update-user');
});

