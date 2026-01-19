<?php

namespace App\Message;

class GenerateTeamPdf
{
    public function __construct(
        public readonly int $teamId
    ) {}
}
