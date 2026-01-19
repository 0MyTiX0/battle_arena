<?php

namespace App\MessageHandler;

use App\Message\SendAdminNotification;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use App\Service\MailerService;
use Psr\Log\LoggerInterface;

#[AsMessageHandler]
class SendAdminNotificationMessageHandler
{
    public function __construct(
        private LoggerInterface $logger,
        private MailerService $mailer
    ) {}

    public function __invoke(SendAdminNotification $message): void
    {
        $this->mailer->sendAdminNotification($message->adminEmail);
        $this->logger->info('Admin notified: ' . $message->adminEmail);
    }
}
