<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class Document extends Model
{
    protected $casts = ['archived_at' => 'datetime'];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function docusealTemplate(): BelongsTo
    {
        return $this->belongsTo(DocusealTemplate::class);
    }

    public function docusealSubmission(): BelongsTo
    {
        return $this->belongsTo(DocusealSubmission::class);
    }

    public function attendee(): BelongsTo
    {
        return $this->belongsTo(Attendee::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): void
    {
        $query->whereNotNull('archived_at');
    }

    public function scopeDraft(Builder $query): void
    {
        $query->whereNull('docuseal_submission_id');
    }

    public function draft(): bool
    {
        return $this->docuseal_submission_id === null;
    }

    public function status(): string
    {
        return $this->draft() ? 'draft' : $this->docusealSubmission->status();
    }

    public function docusealSubmitters(): Collection
    {
        return $this->draft() ? collect() : $this->docusealSubmission->docusealSubmitters;
    }

    public function completed(): bool
    {
        return (bool) $this->docusealSubmission?->completed();
    }

    public function expired(): bool
    {
        return (bool) $this->docusealSubmission?->expired();
    }

    public function completedAt(): ?CarbonInterface
    {
        return $this->docusealSubmission?->completed_at;
    }
}
