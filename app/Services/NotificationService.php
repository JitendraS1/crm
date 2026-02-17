<?php

namespace App\Services;

class NotificationService
{
    public function sendWhatsApp(string $phone, string $message): void
    {
        // Integrate WhatsApp Cloud API with queued jobs in production.
    }

    public function sendSms(string $phone, string $message): void
    {
        // Integrate Twilio or MSG91 provider adapters here.
    }

    public function sendEmail(string $email, string $subject, string $body): void
    {
        // Use Laravel Mailables + SMTP credentials from .env.
    }
}
