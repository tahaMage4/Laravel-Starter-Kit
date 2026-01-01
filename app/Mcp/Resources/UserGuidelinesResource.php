<?php

declare(strict_types=1);

namespace App\Mcp\Resources;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Resource;

final class UserGuidelinesResource extends Resource
{
    /**
     * The resource's name.
     */
    protected string $name = 'user-guidelines';

    /**
     * The resource's URI.
     */
    protected string $uri = 'file://resources/user-guidelines';

    /**
     * The resource's MIME type.
     */
    protected string $mimeType = 'text/markdown';

    /**
     * The resource's description.
     */
    protected string $description = <<<'MARKDOWN'
        Guidelines and best practices for user management operations.
        Includes security considerations, data handling, and compliance notes.
    MARKDOWN;

    /**
     * Handle the resource request.
     */
    public function handle(Request $request): Response
    {
        return Response::text($this->getGuidelines());
    }

    /**
     * Get the user management guidelines content.
     */
    private function getGuidelines(): string
    {
        return <<<'MARKDOWN'
# User Management Guidelines

## Data Privacy & Security

### Sensitive Data Handling
- **Never expose passwords** - Passwords are hashed and should never be returned in responses
- **Protect tokens** - Remember tokens and API tokens are confidential
- **Email privacy** - Consider email addresses as PII (Personally Identifiable Information)

### Access Control
- Verify authorization before performing user operations
- Log all user modifications for audit trails
- Use rate limiting on user creation and updates

## User Lifecycle

### Registration
1. Validate email format and uniqueness
2. Enforce password strength requirements (min 8 characters)
3. Send verification email for email confirmation
4. Create user with unverified status initially

### Email Verification
- Users must verify email before accessing protected features
- Verification links expire after a set period
- Allow resending verification emails with rate limiting

### Authentication Methods
1. **Standard Login**: Email + Password
2. **Social Login**: OAuth providers (Google, GitHub, etc.)
3. **API Tokens**: Sanctum personal access tokens

## User Data Structure

### Core Fields
| Field | Type | Description |
|-------|------|-------------|
| id | integer | Unique identifier |
| name | string | User's display name |
| email | string | Unique email address |
| email_verified_at | datetime | Verification timestamp |
| password | string (hashed) | Bcrypt hashed password |
| created_at | datetime | Account creation time |
| updated_at | datetime | Last modification time |

### Social Login Fields
| Field | Type | Description |
|-------|------|-------------|
| provider | string | OAuth provider name |
| provider_id | string | External provider user ID |
| avatar | string | Profile picture URL |

## Best Practices

### Creating Users
- Always validate input data
- Use strong password requirements
- Check email uniqueness before creation
- Send verification emails for standard registrations

### Updating Users
- Use partial updates when possible
- Reset email verification if email changes
- Log all changes for audit purposes
- Validate new email uniqueness

### Searching Users
- Use pagination for large result sets
- Limit search results to prevent overloading
- Be careful with fuzzy matching on sensitive data

### Deleting Users (Soft Delete Recommended)
- Consider GDPR/privacy compliance
- Archive or anonymize rather than hard delete
- Handle cascade deletions carefully

## Error Handling

### Common Errors
- `User not found`: Invalid ID or email provided
- `Email already exists`: Duplicate email on create/update
- `Validation failed`: Invalid input data format
- `Unauthorized`: Insufficient permissions

### Error Response Format
```json
{
    "error": true,
    "message": "Description of the error",
    "code": "ERROR_CODE"
}
```

## Compliance Notes

### GDPR Considerations
- Users have right to access their data
- Users can request data deletion
- Maintain records of consent
- Report data breaches within 72 hours

### Password Security
- Minimum 8 characters enforced
- Passwords hashed using bcrypt
- Never log or expose plain passwords
- Support password reset via email
MARKDOWN;
    }
}

