<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Mailtrap\Helper\ResponseHelper;
use Mailtrap\MailtrapClient;
use Mailtrap\Mime\MailtrapEmail;
use Symfony\Component\Mime\Address;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// php artisan send-mail
//
// Sends a test email through the Mailtrap sending API. The API token is read
// from MAILTRAP_API_TOKEN in .env so no credentials live in the codebase.
Artisan::command('send-mail {to? : Recipient email address (defaults to MAIL_SEND_TO in .env)}', function () {
    $apiKey = config('services.mailtrap.api_key') ?: env('MAILTRAP_API_TOKEN');

    if (! $apiKey) {
        $this->error('MAILTRAP_API_TOKEN is not set. Add it to your .env file.');

        return 1;
    }

    $to = $this->argument('to') ?: env('MAIL_SEND_TO', 'codeleap06@gmail.com');

    $email = (new MailtrapEmail)
        ->from(new Address('hello@demomailtrap.co', 'Mailtrap Test'))
        ->to(new Address($to))
        ->subject('You are awesome!')
        ->category('Integration Test')
        ->text('Congrats for sending test email with Mailtrap!');

    $response = MailtrapClient::initSendingEmails(apiKey: $apiKey)->send($email);

    $result = ResponseHelper::toArray($response);

    if (($result['success'] ?? false) === true) {
        $this->info("Email sent to {$to}. Mailtrap response: ".json_encode($result));
    } else {
        $this->error('Mailtrap rejected the email: '.json_encode($result));

        return 1;
    }
})->purpose('Send a test email via Mailtrap');
