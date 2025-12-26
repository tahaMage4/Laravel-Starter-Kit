<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Mail\User\UserVerificationMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

final readonly class SendVerificationEmailService
{
    public function __invoke(User $user): void
    {
        if ($this->shouldSendVerification($user)) {
            $this->queueVerificationEmail($user);
        }
    }

    private function shouldSendVerification(User $user): bool
    {
        return ! $user->hasVerifiedEmail();
    }

    private function queueVerificationEmail(User $user): void
    {
        Mail::to($user->email)->queue(new UserVerificationMail($user));
    }
}
