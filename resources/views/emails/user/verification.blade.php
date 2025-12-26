<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            color: #1b1b18;
        }
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background-color: #1b1b18;
            padding: 32px 40px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            color: #ffffff;
            font-size: 24px;
            font-weight: 600;
        }
        .email-body {
            padding: 40px;
        }
        .email-body h2 {
            margin: 0 0 16px 0;
            font-size: 20px;
            font-weight: 600;
            color: #1b1b18;
        }
        .email-body p {
            margin: 0 0 24px 0;
            line-height: 1.6;
            color: #706f6c;
            font-size: 15px;
        }
        .button-container {
            text-align: center;
            margin: 32px 0;
        }
        .verify-button {
            display: inline-block;
            padding: 14px 32px;
            background-color: #f53003;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 500;
            font-size: 15px;
            transition: background-color 0.2s;
        }
        .verify-button:hover {
            background-color: #d42a02;
        }
        .alternative-link {
            margin-top: 24px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 4px;
        }
        .alternative-link p {
            margin: 0 0 12px 0;
            font-size: 13px;
            color: #706f6c;
        }
        .alternative-link a {
            color: #f53003;
            word-break: break-all;
            font-size: 13px;
        }
        .email-footer {
            padding: 24px 40px;
            background-color: #f9f9f9;
            text-align: center;
            border-top: 1px solid #e3e3e0;
        }
        .email-footer p {
            margin: 0;
            font-size: 13px;
            color: #706f6c;
        }
        @media only screen and (max-width: 600px) {
            .email-container {
                margin: 20px;
            }
            .email-header,
            .email-body,
            .email-footer {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>{{ config('app.name') }}</h1>
        </div>

        <div class="email-body">
            <h2>Hello {{ $user->name }}!</h2>

            <p>
                Thank you for creating an account with us. To get started, please verify your email address by clicking the button below.
            </p>

            <div class="button-container">
                <a href="{{ $verificationUrl }}" class="verify-button">
                    Verify Email Address
                </a>
            </div>

            <p>
                This verification link will expire in 60 minutes. If you did not create an account, no further action is required.
            </p>

            <div class="alternative-link">
                <p>If you're having trouble clicking the button, copy and paste the URL below into your web browser:</p>
                <a href="{{ $verificationUrl }}">{{ $verificationUrl }}</a>
            </div>
        </div>

        <div class="email-footer">
            <p>
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
