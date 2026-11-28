<?php

namespace App\Enums;

enum EventKind: string
{
    case Meeting = 'meeting';
    case Conference = 'conference';
    case Sport = 'sport';

    public function label(): string
    {
        return match ($this) {
            self::Meeting => 'Meeting',
            self::Conference => 'Conference',
            self::Sport => 'Sports event',
        };
    }
}
