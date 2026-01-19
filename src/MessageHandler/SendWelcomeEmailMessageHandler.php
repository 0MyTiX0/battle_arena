<?php

namespace App\MessageHandler;

use App\Message\SendWelcomeEmail;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use App\Service\MailerService;
use Psr\Log\LoggerInterface;

#[AsMessageHandler]
class SendWelcomeEmailMessageHandler
{
    public function __construct(
        private LoggerInterface $logger,
        private MailerService $mailer
    ) {}

    public function __invoke(SendWelcomeEmail $message): void
    {
        $this->mailer->sendWelcome($message->emailAddress);
        $this->logger->info('Welcome email sent to ' . $message->emailAddress);
    }
}


