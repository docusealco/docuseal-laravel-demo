<?php

namespace App\Models;

use App\Enums\SigningStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DocusealSubmitter extends Model
{
    public function docusealSubmission(): BelongsTo
    {
        return $this->belongsTo(DocusealSubmission::class);
    }

    public function attendee(): HasOne
    {
        return $this->hasOne(Attendee::class);
    }

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    protected function status(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            $this->completed_at !== null => SigningStatus::Completed,
            $this->declined_at !== null => SigningStatus::Declined,
            $this->started_at !== null => SigningStatus::Started,
            $this->opened_at !== null => SigningStatus::Opened,
            default => SigningStatus::Awaiting,
        });
    }

    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'started_at' => 'datetime',
            'declined_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }
}
