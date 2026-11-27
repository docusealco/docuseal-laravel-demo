<?php

namespace App\Models;

use App\Support\Base58;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    const KINDS = ['meeting' => 'Meeting', 'conference' => 'Conference', 'sport' => 'Sports event'];

    protected $casts = ['starts_on' => 'date', 'archived_at' => 'datetime'];

    public function __construct(array $attributes = [])
    {
        $this->attributes['slug'] = Base58::generate(14);

        parent::__construct($attributes);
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

    public function scopeActive(Builder $query): void
    {
        $query->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): void
    {
        $query->whereNotNull('archived_at');
    }

    public function kindLabel(): ?string
    {
        return self::KINDS[$this->kind] ?? null;
    }

    public function registrationOpen(): bool
    {
        return $this->docusealTemplate !== null && $this->starts_on >= today();
    }

    public function startsOnChanged(): bool
    {
        return $this->getOriginal('starts_on')?->toDateString() !== $this->starts_on?->toDateString();
    }

    public function validate(): bool
    {
        $this->errors = [];

        if (blank($this->name)) {
            $this->errors[] = "Name can't be blank";
        }
        if ($this->starts_on === null) {
            $this->errors[] = "Date can't be blank";
        }
        if (! array_key_exists((string) $this->kind, self::KINDS)) {
            $this->errors[] = 'Kind is not included in the list';
        }
        if ($this->startsOnChanged() && ($this->starts_on === null || $this->starts_on < today())) {
            $this->errors[] = "Date can't be in the past";
        }

        return ! $this->errors;
    }
}
