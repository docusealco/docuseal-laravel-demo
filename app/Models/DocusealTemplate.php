<?php

namespace App\Models;

use App\Support\Base58;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocusealTemplate extends Model
{
    protected $casts = ['reusable' => 'boolean', 'archived_at' => 'datetime'];

    public function __construct(array $attributes = [])
    {
        $this->attributes['external_id'] = Base58::generate(14);

        parent::__construct($attributes);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function docusealSubmissions(): HasMany
    {
        return $this->hasMany(DocusealSubmission::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): void
    {
        $query->whereNotNull('archived_at');
    }

    public function scopeReusable(Builder $query): void
    {
        $query->where('reusable', true);
    }

    // Stored as a JSON array in a text column, in the same form Rails `serialize :roles, coder: JSON` writes.
    protected function roles(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => json_decode($value ?? '[]', true),
            set: fn (array $value) => json_encode(array_values($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        );
    }
}
