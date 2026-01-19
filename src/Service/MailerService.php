<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class MailerService
{
    public function __construct(
        private MailerInterface $mailer
    ) {}

    public function sendWelcome(string $to): void
    {
        $email = (new Email())
            ->from('noreply@example.com')
            ->to($to)
            ->subject('Bienvenue')
            ->text('Merci pour votre inscription !');

        $this->mailer->send($email);
    }

    public function sendAdminNotification(string $adminEmail): void
    {
        $email = (new Email())
            ->from('noreply@example.com')
            ->to($adminEmail)
            ->subject('Nouvelle inscription')
            ->text('Une nouvelle inscription vient d\'avoir lieu.');

        $this->mailer->send($email);
    }
}
