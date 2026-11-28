<?php

namespace App\Models;

use App\Enums\EventKind;
use App\Models\Concerns\Archivable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    use Archivable;

    protected $perPage = 10;

    protected static function booted(): void
    {
        static::creating(function (Event $event) {
            $event->slug ??= Str::random(14);
        });
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function docusealTemplate(): BelongsTo
    {
        return $this->belongsTo(DocusealTemplate::class);
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(Attendee::class);
    }

    public function isPast(): bool
    {
        return $this->starts_on->isBefore(today());
    }

    public function isRegistrationOpen(): bool
    {
        return $this->docuseal_template_id !== null && ! $this->isPast();
    }

    protected function casts(): array
    {
        return [
            'kind' => EventKind::class,
            'starts_on' => 'date',
        ];
    }
}
