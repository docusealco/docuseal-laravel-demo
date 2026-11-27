<?php

namespace App\Models;

use App\Support\Base58;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DocusealSubmitter extends Model
{
    protected $casts = [
        'opened_at' => 'datetime',
        'started_at' => 'datetime',
        'declined_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function __construct(array $attributes = [])
    {
        $this->attributes['external_id'] = Base58::generate(14);

        parent::__construct($attributes);
    }

    public function docusealSubmission(): BelongsTo
    {
        return $this->belongsTo(DocusealSubmission::class);
    }

    public function attendee(): HasOne
    {
        return $this->hasOne(Attendee::class);
    }

    public function completed(): bool
    {
        return $this->completed_at !== null;
    }

    public function status(): string
    {
        return match (true) {
            $this->completed_at !== null => 'completed',
            $this->declined_at !== null => 'declined',
            $this->started_at !== null => 'started',
            $this->opened_at !== null => 'opened',
            default => 'awaiting',
        };
    }
}
