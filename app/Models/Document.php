<?php

namespace App\Models;

use App\Enums\SigningStatus;
use App\Models\Concerns\Archivable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use Archivable;

    protected $perPage = 10;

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

    #[Scope]
    protected function draft(Builder $query): void
    {
        $query->whereNull('docuseal_submission_id');
    }

    public function isDraft(): bool
    {
        return $this->docuseal_submission_id === null;
    }

    public function isCompleted(): bool
    {
        return (bool) $this->docusealSubmission?->isCompleted();
    }

    public function isExpired(): bool
    {
        return (bool) $this->docusealSubmission?->isExpired();
    }

    public function isViewable(): bool
    {
        return ! $this->isArchived() || $this->isCompleted();
    }

    protected function status(): Attribute
    {
        return Attribute::get(fn () => $this->docusealSubmission?->status ?? SigningStatus::Draft);
    }

    protected function submitters(): Attribute
    {
        return Attribute::get(fn () => $this->docusealSubmission?->docusealSubmitters ?? new Collection);
    }

    protected function completedAt(): Attribute
    {
        return Attribute::get(fn () => $this->docusealSubmission?->completed_at);
    }
}
