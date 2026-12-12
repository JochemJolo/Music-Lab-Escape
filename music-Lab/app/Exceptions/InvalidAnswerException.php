<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Het antwoord is niet bruikbaar voor dit puzzeltype. De melding is bedoeld
 * voor de speler en wordt door de controller als validatiefout getoond.
 */
class InvalidAnswerException extends RuntimeException
{
    public static function chooseOption(): self
    {
        return new self('Kies een antwoord.');
    }

    public static function incompletePairs(): self
    {
        return new self('Koppel alle vier de fragmenten aan een instrument.');
    }

    public static function duplicatePair(): self
    {
        return new self('Elk fragment en elk instrument kan maar één keer.');
    }
}
