<?php

namespace App\Support;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

// Sends an email, but never stops the page if the mail server is not available
class MailSender
{
    public static function send(?string $to, Mailable $mail): void
    {
        if (! $to) {
            return;
        }

        try {
            Mail::to($to)->send($mail);
        } catch (\Throwable $e) {
            Log::warning('Email could not be sent: ' . $e->getMessage());
        }
    }
}
