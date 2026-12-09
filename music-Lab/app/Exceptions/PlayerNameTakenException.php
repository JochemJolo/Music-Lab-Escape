<?php

namespace App\Exceptions;

use RuntimeException;

class PlayerNameTakenException extends RuntimeException
{
    public static function inSession(string $name): self
    {
        return new self("De naam {$name} is al in gebruik. Kies een andere naam.");
    }
}
