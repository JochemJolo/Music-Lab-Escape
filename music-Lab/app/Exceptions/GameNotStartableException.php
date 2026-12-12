<?php

namespace App\Exceptions;

use RuntimeException;

class GameNotStartableException extends RuntimeException
{
    public static function alreadyStarted(): self
    {
        return new self('Dit spel is al begonnen.');
    }

    public static function withoutPlayers(): self
    {
        return new self('Er is nog niemand. Laat spelers meedoen met de code.');
    }

    public static function withoutPuzzles(): self
    {
        return new self('Deze puzzelset heeft nog geen puzzels. Kies een andere set.');
    }

    public static function invalidPuzzle(): self
    {
        return new self('Deze puzzelset heeft een puzzel met ongeldige gegevens. Kies een andere set.');
    }
}
