<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Attendee extends Model
{
    protected $perPage = 10;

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

    #[Scope]
    protected function signed(Builder $query): void
    {
        $query->whereHas('docusealSubmitter', fn (Builder $query) => $query->whereNotNull('completed_at'));
    }

    protected function email(): Attribute
    {
        return Attribute::set(fn (string $value) => Str::lower($value));
    }
}
