<?php

declare(strict_types=1);

namespace App\Mcp\Servers;

use App\Mcp\Prompts\UserOnboardingPrompt;
use App\Mcp\Prompts\UserSupportPrompt;
use App\Mcp\Resources\UserGuidelinesResource;
use App\Mcp\Resources\UserSchemaResource;
use App\Mcp\Tools\CreateUserTool;
use App\Mcp\Tools\GetUserTool;
use App\Mcp\Tools\ListUsersTool;
use App\Mcp\Tools\SearchUsersTool;
use App\Mcp\Tools\UpdateUserTool;
use Laravel\Mcp\Server;

final class UserServer extends Server
{
    /**
     * The MCP server's name.
     */
    protected string $name = 'User Server';

    /**
     * The MCP server's version.
     */
    protected string $version = '1.0.0';

    /**
     * The MCP server's instructions for the LLM.
     */
    protected string $instructions = <<<'MARKDOWN'
        # User Server

        This MCP server provides user management capabilities for the Laravel application.

        ## Available Tools

        1. **list-users**: List all users with optional pagination and filtering
           - Supports filtering by verification status
           - Returns paginated results

        2. **get-user**: Get a specific user by ID or email
           - Returns full user details
           - Excludes sensitive fields (password, tokens)

        3. **search-users**: Search users by name or email
           - Fuzzy search support
           - Returns matching users with relevance

        4. **create-user**: Create a new user account
           - Requires name, email, and password
           - Returns the created user

        5. **update-user**: Update an existing user's information
           - Supports partial updates
           - Cannot modify password through this tool

        ## Available Resources

        - **user-guidelines**: Best practices for user management
        - **user-schema**: JSON schema for user data structure

        ## Available Prompts

        - **user-onboarding**: Guide for onboarding new users
        - **user-support**: Template for user support interactions

        ## Security Notes

        - Passwords are never exposed in responses
        - User tokens and remember tokens are hidden
        - All user data follows Laravel's Sanctum authentication
    MARKDOWN;

    /**
     * The tools registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Tool>>
     */
    protected array $tools = [
        ListUsersTool::class,
        GetUserTool::class,
        SearchUsersTool::class,
        CreateUserTool::class,
        UpdateUserTool::class,
    ];

    /**
     * The resources registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Resource>>
     */
    protected array $resources = [
        UserGuidelinesResource::class,
        UserSchemaResource::class,
    ];

    /**
     * The prompts registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Prompt>>
     */
    protected array $prompts = [
        UserOnboardingPrompt::class,
        UserSupportPrompt::class,
    ];
}


