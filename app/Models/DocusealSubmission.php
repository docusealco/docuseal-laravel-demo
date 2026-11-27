<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocusealSubmission extends Model
{
    const STATUSES = ['declined', 'awaiting', 'opened', 'started', 'completed'];

    protected $casts = ['completed_at' => 'datetime', 'expired_at' => 'datetime'];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function docusealTemplate(): BelongsTo
    {
        return $this->belongsTo(DocusealTemplate::class);
    }

    public function docusealSubmitters(): HasMany
    {
        return $this->hasMany(DocusealSubmitter::class);
    }

    public function completed(): bool
    {
        return $this->completed_at !== null;
    }

    public function expired(): bool
    {
        return $this->expired_at !== null && ! $this->completed();
    }

    public function status(): ?string
    {
        if ($this->expired()) {
            return 'expired';
        }

        return $this->docusealSubmitters
            ->map(fn (DocusealSubmitter $submitter) => $submitter->status())
            ->sortBy(fn (string $status) => array_search($status, self::STATUSES))
            ->first();
    }
}
