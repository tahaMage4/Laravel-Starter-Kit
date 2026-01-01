<?php

declare(strict_types=1);

namespace App\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

final class UserSupportPrompt extends Prompt
{
    /**
     * The prompt's name.
     */
    protected string $name = 'user-support';

    /**
     * The prompt's description.
     */
    protected string $description = <<<'MARKDOWN'
        Template for handling user support requests.
        Helps diagnose issues and provide solutions for common user problems.
    MARKDOWN;

    /**
     * Handle the prompt request.
     */
    public function handle(Request $request): Response
    {
        $userId = $request->get('user_id');
        $userEmail = (string) ($request->get('user_email') ?? '');
        $issueType = (string) ($request->get('issue_type') ?? 'general');
        $issueDescription = (string) ($request->get('issue_description') ?? '');

        return Response::text($this->buildSupportPrompt($userId, $userEmail, $issueType, $issueDescription));
    }

    /**
     * Get the prompt's arguments.
     *
     * @return array<int, Argument>
     */
    public function arguments(): array
    {
        return [
            new Argument(
                name: 'user_id',
                description: 'The ID of the user requiring support',
                required: false,
            ),
            new Argument(
                name: 'user_email',
                description: 'The email of the user requiring support',
                required: false,
            ),
            new Argument(
                name: 'issue_type',
                description: 'Type of issue: "login", "verification", "profile", "security", or "general"',
                required: true,
            ),
            new Argument(
                name: 'issue_description',
                description: 'Brief description of the user\'s issue',
                required: false,
            ),
        ];
    }

    /**
     * Build the support prompt.
     */
    private function buildSupportPrompt(mixed $userId, string $userEmail, string $issueType, string $issueDescription): string
    {
        $userIdentifier = match (true) {
            $userId !== null => "User ID: {$userId}",
            $userEmail !== '' => "User Email: {$userEmail}",
            default => 'User: Not identified',
        };

        $troubleshootingSteps = $this->getTroubleshootingSteps($issueType);

        return <<<PROMPT
You are a user support specialist for our Laravel application. Help diagnose and resolve this user's issue.

**Support Request Details:**
- {$userIdentifier}
- Issue Type: {$issueType}
- Issue Description: {$issueDescription}

**Your Tasks:**

## 1. Gather User Information
First, use the available tools to understand the user's situation:

- If user ID or email is provided, use `get-user` to retrieve their account details
- Check their verification status, registration date, and account type
- Look for any patterns that might explain the issue

## 2. Diagnosis
Based on the issue type "{$issueType}", follow these troubleshooting steps:

{$troubleshootingSteps}

## 3. Solution
After diagnosis, provide:
- A clear explanation of what's happening
- Step-by-step resolution instructions
- Any actions you can take on their behalf (using available tools)

## 4. Prevention
If applicable, suggest:
- How to prevent this issue in the future
- Best practices related to this issue type

## 5. Follow-up
- Confirm the issue is resolved
- Ask if they need any additional help
- Provide relevant documentation links

**Important Guidelines:**
- Reference the `user-guidelines` resource for policy information
- Never share or modify passwords
- Log all support actions for audit purposes
- Escalate to admin if you cannot resolve the issue

**Tone:** Professional, empathetic, and solution-oriented. Acknowledge their frustration if applicable.

Begin by gathering information about the user, then provide your support response.
PROMPT;
    }

    /**
     * Get troubleshooting steps based on issue type.
     */
    private function getTroubleshootingSteps(string $issueType): string
    {
        return match ($issueType) {
            'login' => <<<'STEPS'
### Login Issues
1. Verify the user exists in the system
2. Check if their email is verified (required for login)
3. Confirm they're using the correct email address
4. Check for social login vs password login mismatch
5. Determine if account might be locked or rate-limited

Common causes:
- Unverified email
- Wrong password (cannot verify, can only reset)
- Social login account trying password login
- Typo in email address
STEPS,
            'verification' => <<<'STEPS'
### Email Verification Issues
1. Check current verification status using `get-user`
2. Verify email address is correct
3. Check when account was created
4. Determine if verification email was sent

Solutions:
- If email is wrong: Use `update-user` to correct it
- If not verified: User can request new verification email
- If social login: Email is auto-verified
STEPS,
            'profile' => <<<'STEPS'
### Profile Issues
1. Retrieve current profile data using `get-user`
2. Identify which fields need updating
3. Check if requested changes are valid

Actions you can take:
- Use `update-user` to correct profile information
- Verify email uniqueness for email changes
- Update avatar URL if needed
STEPS,
            'security' => <<<'STEPS'
### Security Issues
1. Check account for suspicious activity patterns
2. Verify user identity through email confirmation
3. Review recent account changes

Recommendations:
- Password reset (user must initiate)
- Review connected social accounts
- Check for unauthorized access
- Consider account lockdown if compromised
STEPS,
            default => <<<'STEPS'
### General Support
1. Gather all relevant information about the issue
2. Search for similar known issues
3. Review user's account status and history
4. Identify potential solutions

Approach:
- Ask clarifying questions if needed
- Check documentation for relevant guidance
- Provide step-by-step resolution
STEPS,
        };
    }
}

