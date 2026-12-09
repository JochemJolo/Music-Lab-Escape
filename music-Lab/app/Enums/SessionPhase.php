<?php

namespace App\Enums;

enum SessionPhase: string
{
    case Question = 'question';
    case Revealed = 'revealed';
}
