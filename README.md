<p align="center">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20Logo%20Lockup%20Vertical/2%20Logo%20Lockup%20Vertical%20Black.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
    <a href="https://github.com/nunomaduro/laravel-starter-kit/actions"><img src="https://github.com/nunomaduro/laravel-starter-kit/actions/workflows/tests.yml/badge.svg" alt="Build Status"></a>
    <a href="https://packagist.org/packages/nunomaduro/laravel-starter-kit"><img src="https://img.shields.io/packagist/dt/nunomaduro/laravel-starter-kit" alt="Total Downloads"></a>
    <a href="https://packagist.org/packages/nunomaduro/laravel-starter-kit"><img src="https://img.shields.io/packagist/v/nunomaduro/laravel-starter-kit" alt="Latest Stable Version"></a>
    <a href="https://packagist.org/packages/nunomaduro/laravel-starter-kit"><img src="https://img.shields.io/packagist/l/nunomaduro/laravel-starter-kit" alt="License"></a>
</p>

## Introduction

**Laravel Starter Kit** is an ultra-strict, type-safe [Laravel](https://laravel.com) skeleton engineered for developers who refuse to compromise on code quality. This opinionated starter kit enforces rigorous development standards through meticulous tooling configuration and architectural decisions that prioritize type safety, immutability, and fail-fast principles.

## Core Philosophy

Modern PHP has evolved into a mature, type-safe language. This starter kit changes the paradigm by enforcing:

- **100% Type Coverage**: Every method, property, and parameter is explicitly typed.
- **Zero Tolerance for Code Smells**: Rector and PHPStan at maximum strictness catch issues before they become bugs.
- **Immutable-First Architecture**: Data structures favor immutability to prevent unexpected mutations.
- **Fail-Fast Philosophy**: Errors are caught at compile-time, not runtime.
- **Automated Code Quality**: Pre-configured tools ensure consistent, pristine code across your entire team.
- **Optimized Defaults**: Includes **[Essentials](https://github.com/nunomaduro/essentials)**, strict models, auto eager loading, and immutable dates.

## Key Features

- **🚀 Performance**: Powered by [Laravel Octane](https://laravel.com/docs/octane) for high-performance execution.
- **🛡️ Security**: [Laravel Sanctum](https://laravel.com/docs/sanctum) for API authentication and [Socialite](https://laravel.com/docs/socialite) for OAuth.
- **🧪 Testing**: [Pest PHP](https://pestphp.com) with 100% coverage requirements and browser testing support.
- **✨ DX**: [Laravel Pail](https://github.com/laravel/pail) for log monitoring and [Laravel Tail](https://github.com/laravel/tail) for effortless terminal monitoring.
- **🛠️ Quality Control**: Custom [Rector](https://getrector.com) rules, [PHPStan](https://phpstan.org), and [Pint](https://laravel.com/docs/pint) for formatting.

## Getting Started

> [!IMPORTANT]
> **Requires [PHP 8.4+](https://php.net/releases/)**.



### Initial Setup

Navigate to your project and complete the setup:

```bash
# Setup project
composer setup

# Start the development server
composer dev
```

### Optional: Browser Testing Setup

If you plan to use Pest's browser testing capabilities:

```bash
npm install playwright
npx playwright install
```

### Verify Installation

Run the test suite to ensure everything is configured correctly:

```bash
composer test
```

You should see 100% test coverage and all quality checks passing.

## MCP Server (AI Integration)

This starter kit includes a fully functional **Model Context Protocol (MCP)** server for AI integration. AI clients like Claude, ChatGPT, and Cursor can connect to your application and interact with your data.

### Available MCP Endpoint

- `/mcp/user` - User management server with tools, resources, and prompts

### Testing the MCP Server

Use the built-in MCP Inspector to test and debug your MCP server:

```bash
php artisan mcp:inspector mcp/user
```

### Available Tools

| Tool | Description |
|------|-------------|
| `list-users` | List users with pagination and filtering |
| `get-user` | Get user by ID or email |
| `search-users` | Search users by name or email |
| `create-user` | Create a new user account |
| `update-user` | Update user information |

### Connecting AI Clients

Add to your AI client's MCP configuration:

```json
{
  "mcpServers": {
    "laravel-user": {
      "url": "http://localhost:8000/mcp/user"
    }
  }
}
```

## Available Tooling

### Development
- `composer dev` - Starts Laravel server, queue worker, log monitoring, and Vite dev server concurrently.
- `composer setup` - Installs dependencies, generates keys, and runs migrations.

### Code Quality
- `composer lint` - Runs Rector (refactoring), Pint (PHP formatting), and Prettier (JS/TS formatting).
- `composer test:lint` - Dry-run mode for CI/CD pipelines.

### Testing
- `composer test:type-coverage` - Ensures 100% type coverage with Pest.
- `composer test:types` - Runs PHPStan at level 9 (maximum strictness).
- `composer test:unit` - Runs Pest tests with 100% code coverage requirement.
- `composer test` - Runs the complete test suite (type coverage, unit tests, linting, static analysis).

### Maintenance
- `composer update:requirements` - Updates all PHP and NPM dependencies to latest versions.

## Contributing

We welcome contributions! Please follow these guidelines:

1.  **Strict Typing**: All new code must be 100% type-covered.
2.  **Linting**: Run `composer lint` before submitting a PR.
3.  **Tests**: Ensure all tests pass via `composer test`.
4.  **Follow PSR**: Adhere to PSR-12 and Laravel's coding standards.

## License

**Laravel Starter Kit** under the **[MIT license](https://opensource.org/licenses/MIT)**.
