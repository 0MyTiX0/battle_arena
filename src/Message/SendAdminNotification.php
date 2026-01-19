<?php

namespace App\Message;

class SendAdminNotification
{
    public function __construct(
        public readonly string $adminEmail
    ) {}
}
