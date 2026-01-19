<?php

namespace App\Message;

class GenerateTournamentPdf
{
    private int $tournamentId;

    public function __construct(int $tournamentId)
    {
        $this->tournamentId = $tournamentId;
    }

    public function getTournamentId(): int
    {
        return $this->tournamentId;
    }
}