<?php

namespace App\Models;

use App\Enums\SigningStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocusealSubmission extends Model
{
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

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    public function isExpired(): bool
    {
        return $this->expired_at !== null && ! $this->isCompleted();
    }

    protected function status(): Attribute
    {
        return Attribute::get(function () {
            if ($this->isExpired()) {
                return SigningStatus::Expired;
            }

            return $this->docusealSubmitters
                ->map(fn (DocusealSubmitter $submitter) => $submitter->status)
                ->sortBy(fn (SigningStatus $status) => $status->rank())
                ->first() ?? SigningStatus::Awaiting;
        });
    }

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }
}
