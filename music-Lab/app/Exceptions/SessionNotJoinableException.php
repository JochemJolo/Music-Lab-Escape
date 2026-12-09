<?php

namespace App\Exceptions;

use RuntimeException;

class SessionNotJoinableException extends RuntimeException
{
    public static function alreadyStarted(): self
    {
        return new self('Dit spel is al begonnen. Je kunt niet meer meedoen.');
    }
}
