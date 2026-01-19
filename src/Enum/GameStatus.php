<?php

namespace App\Enum;

enum GameStatus: string
{
    case PENDING = 'PENDING';
    case WAITING_VALIDATION = 'WAITING_VALIDATION';
    case CONFLICT = 'CONFLICT';
    case FINISHED = 'FINISHED';
}