<?php

namespace App\Enums;

enum SigningStatus: string
{
    case Draft = 'draft';
    case Expired = 'expired';
    case Declined = 'declined';
    case Awaiting = 'awaiting';
    case Opened = 'opened';
    case Started = 'started';
    case Completed = 'completed';

    public function rank(): int
    {
        return array_search($this, self::cases(), true);
    }
}
