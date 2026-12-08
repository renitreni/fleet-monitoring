<?php

namespace App\Enums;

enum DocumentCategory: string
{
    case Receipt = 'receipt';
    case Registration = 'registration';
    case Insurance = 'insurance';
    case Inspection = 'inspection';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Receipt => 'Receipt',
            self::Registration => 'Registration',
            self::Insurance => 'Insurance',
            self::Inspection => 'Inspection',
            self::Other => 'Other',
        };
    }
}
