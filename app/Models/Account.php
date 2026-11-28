<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

#[Hidden(['password'])]
class Account extends Authenticatable
{
    public const string DEMO_PASSWORD = 'password';

    public const array DEMO_EMAILS = ['northside@example.com', 'lakeshore@example.com', 'summit@example.com'];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(Attendee::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function docusealSubmissions(): HasMany
    {
        return $this->hasMany(DocusealSubmission::class);
    }

    public function docusealTemplates(): HasMany
    {
        return $this->hasMany(DocusealTemplate::class);
    }

    #[Scope]
    protected function demo(Builder $query): void
    {
        $query->whereIn('email', self::DEMO_EMAILS)->orderBy('id');
    }

    protected function email(): Attribute
    {
        return Attribute::set(fn (string $value) => Str::lower($value));
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
