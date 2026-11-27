<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Attendee extends Model
{
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function docusealSubmitter(): BelongsTo
    {
        return $this->belongsTo(DocusealSubmitter::class);
    }

    public function document(): HasOne
    {
        return $this->hasOne(Document::class);
    }

    public function slug(): string
    {
        return $this->docusealSubmitter->slug;
    }

    public function status(): string
    {
        return $this->docusealSubmitter->status();
    }

    public function completed(): bool
    {
        return $this->docusealSubmitter->completed();
    }

    public function completedAt(): ?CarbonInterface
    {
        return $this->docusealSubmitter->completed_at;
    }

    public function validate(): bool
    {
        $this->errors = [];

        if (blank($this->name)) {
            $this->errors[] = "Name can't be blank";
        }
        if (blank($this->email)) {
            $this->errors[] = "Email can't be blank";
        }
        if (! preg_match(self::EMAIL_FORMAT, (string) $this->email)) {
            $this->errors[] = 'Email is invalid';
        }
        if (self::where('event_id', $this->event_id)->where('email', $this->email)->whereKeyNot($this->id)->exists()) {
            $this->errors[] = 'Email is already registered for this event';
        }

        return ! $this->errors;
    }

    protected function email(): Attribute
    {
        return Attribute::make(set: fn (?string $value) => $value === null ? null : mb_strtolower(trim($value)));
    }
}
