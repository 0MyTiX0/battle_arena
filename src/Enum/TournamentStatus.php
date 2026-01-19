<?php

namespace App\Enum;

enum TournamentStatus: string
{
    case OPEN = 'OPEN';
    case STARTED = 'STARTED';
    case CLOSED = 'CLOSED';
}