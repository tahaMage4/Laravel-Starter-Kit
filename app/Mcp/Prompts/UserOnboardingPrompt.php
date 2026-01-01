<?php

declare(strict_types=1);

namespace App\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

final class UserOnboardingPrompt extends Prompt
{
    /**
     * The prompt's name.
     */
    protected string $name = 'user-onboarding';

    /**
     * The prompt's description.
     */
    protected string $description = <<<'MARKDOWN'
        Generate an onboarding guide for new users.
        Provides step-by-step instructions customized to the user's context.
    MARKDOWN;

    /**
     * Handle the prompt request.
     */
    public function handle(Request $request): Response
    {
        $userName = (string) ($request->get('user_name') ?? 'there');
        $accountType = (string) ($request->get('account_type') ?? 'standard');
        $features = (string) ($request->get('features') ?? 'all');

        return Response::text($this->buildOnboardingPrompt($userName, $accountType, $features));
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
                name: 'user_name',
                description: 'The user\'s name for personalized greeting',
                required: false,
            ),
            new Argument(
                name: 'account_type',
                description: 'Type of account: "standard", "social", or "api"',
                required: false,
            ),
            new Argument(
                name: 'features',
                description: 'Features to highlight: "all", "basic", "advanced"',
                required: false,
            ),
        ];
    }

    /**
     * Build the onboarding prompt.
     */
    private function buildOnboardingPrompt(string $userName, string $accountType, string $features): string
    {
        $accountTypeInstructions = match ($accountType) {
            'social' => 'This user registered via social login (Google, GitHub, etc.), so their email is already verified.',
            'api' => 'This user needs API access. Focus on Sanctum token creation and API authentication.',
            default => 'This is a standard user who registered with email/password and may need to verify their email.',
        };

        $featuresFocus = match ($features) {
            'basic' => 'Focus on essential features only: login, profile, and basic navigation.',
            'advanced' => 'Include advanced features: API tokens, social connections, and security settings.',
            default => 'Cover all available features comprehensively.',
        };

        return <<<PROMPT
You are an onboarding assistant for our Laravel application. Please create a welcoming and helpful onboarding guide for this user.

**User Context:**
- Name: {$userName}
- Account Type: {$accountTypeInstructions}
- Feature Focus: {$featuresFocus}

**Instructions:**

Create a personalized onboarding experience that includes:

## 1. Welcome Message
- Greet the user by name
- Express excitement about them joining
- Set expectations for what they'll learn

## 2. Getting Started Checklist
Based on their account type, create a checklist:

For Standard Users:
- [ ] Verify email address (if not already verified)
- [ ] Complete profile information
- [ ] Explore the dashboard
- [ ] Set up security preferences

For Social Login Users:
- [ ] Review connected account
- [ ] Complete profile details
- [ ] Explore the dashboard

For API Users:
- [ ] Generate API token
- [ ] Review API documentation
- [ ] Test first API call
- [ ] Set up token permissions

## 3. Feature Highlights
Based on the features focus, highlight:
- Key functionality they should try first
- Tips for getting the most value
- Common workflows

## 4. Help & Support
- Where to find documentation
- How to get support
- Community resources

## 5. Next Steps
- Suggest 2-3 specific actions to take
- Provide links or instructions for each

**Tone:** Friendly, helpful, and encouraging. Avoid jargon and keep instructions clear.

Before providing the guide, use the available tools to:
1. Check if the user exists using `get-user` tool (if you have their email)
2. Reference the `user-guidelines` resource for best practices
3. Use the `user-schema` resource to understand the data structure

Now, generate the personalized onboarding guide for {$userName}.
PROMPT;
    }
}

