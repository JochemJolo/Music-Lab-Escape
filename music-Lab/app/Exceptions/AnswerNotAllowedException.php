<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Een antwoord mag nu niet worden opgeslagen. De melding is bedoeld voor
 * de speler en wordt door de controller als validatiefout getoond.
 */
class AnswerNotAllowedException extends RuntimeException
{
    public static function notStarted(): self
    {
        return new self('Het spel is nog niet begonnen.');
    }

    public static function finished(): self
    {
        return new self('Het spel is al klaar.');
    }

    public static function revealed(): self
    {
        return new self('De onthulling is al begonnen. Je kunt niet meer antwoorden.');
    }

    public static function alreadyAnswered(): self
    {
        return new self('Je hebt al antwoord gegeven.');
    }

    public static function notCurrentPuzzle(): self
    {
        return new self('Dit is niet de puzzel van nu.');
    }

    public static function noCurrentPuzzle(): self
    {
        return new self('Er is nu geen puzzel om te beantwoorden.');
    }

    public static function optionNotInPuzzle(): self
    {
        return new self('Kies een antwoord dat bij deze puzzel hoort.');
    }

    public static function unsupportedType(): self
    {
        return new self('Dit puzzeltype kan nog niet worden beantwoord.');
    }
}
