<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    const DEMO_PASSWORD = 'password';

    const DEMO_ACCOUNTS = [
        ['name' => 'Northside Tech Meetups', 'email' => 'northside@example.com'],
        ['name' => 'Lakeshore Running Club', 'email' => 'lakeshore@example.com'],
        ['name' => 'Summit Events Co', 'email' => 'summit@example.com'],
    ];

    public ?string $password = null;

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

    public static function normalizeEmail(string $email): string
    {
        return mb_strtolower(trim($email));
    }

    public static function authenticateBy(string $email, string $password): ?self
    {
        $account = self::where('email', self::normalizeEmail($email))->first();

        // Rails wrote $2a$ bcrypt digests, which password_verify accepts and Hash::check rejects.
        return $account && $password !== '' && password_verify($password, $account->password_digest) ? $account : null;
    }

    public function setPassword(?string $password): void
    {
        if ($password === null || $password === '') {
            return;
        }

        $this->password = $password;
        $this->password_digest = preg_replace('/\A\$2y\$/', '\$2a\$', password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]));
    }

    public function validate(): bool
    {
        $this->errors = [];

        if (blank($this->password_digest)) {
            $this->errors[] = "Password can't be blank";
        }
        if ($this->password !== null && strlen($this->password) > 72) {
            $this->errors[] = 'Password is too long';
        }
        if (blank($this->name)) {
            $this->errors[] = "Name can't be blank";
        }
        if (blank($this->email)) {
            $this->errors[] = "Email can't be blank";
        }
        if (self::where('email', $this->email)->whereKeyNot($this->id)->exists()) {
            $this->errors[] = 'Email has already been taken';
        }
        if (! preg_match(self::EMAIL_FORMAT, (string) $this->email)) {
            $this->errors[] = 'Email is invalid';
        }
        if ($this->password !== null && mb_strlen($this->password) < 6) {
            $this->errors[] = 'Password is too short (minimum is 6 characters)';
        }

        return ! $this->errors;
    }

    protected function email(): Attribute
    {
        return Attribute::make(set: fn (?string $value) => $value === null ? null : self::normalizeEmail($value));
    }
}
