<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Problems that a visitor can report about a question.
 */
enum ReportReason: string implements HasLabel
{
    case WrongAnswer = 'wrong-answer';
    case Unclear = 'unclear';
    case Explanation = 'explanation';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::WrongAnswer => 'The correct answer looks wrong',
            self::Unclear => 'There is a typo or the text is unclear',
            self::Explanation => 'The explanation does not help',
            self::Other => 'Something else',
        };
    }
}
