<?php

namespace App\Models;

use App\Models\Concerns\Archivable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocusealTemplate extends Model
{
    use Archivable;

    protected $perPage = 10;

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

    #[Scope]
    protected function reusable(Builder $query): void
    {
        $query->where('reusable', true);
    }

    protected function casts(): array
    {
        return [
            'reusable' => 'boolean',
            'roles' => 'array',
        ];
    }
}
