<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class ProxySetting extends Model
{
    protected $fillable = [
        'name',
        'host',
        'port',
        'protocol',
        'username',
        'encrypted_password',
        'is_active',
        'last_tested_at',
        'last_status',
        'last_error',
        'success_count',
        'failure_count',
    ];

    protected $hidden = ['encrypted_password'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_tested_at' => 'datetime',
        ];
    }

    public function setPasswordAttribute(?string $value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $this->attributes['encrypted_password'] = Crypt::encryptString($value);
    }

    public function getDecryptedPassword(): ?string
    {
        if (! $this->encrypted_password) {
            return null;
        }

        try {
            return Crypt::decryptString($this->encrypted_password);
        } catch (\Throwable) {
            return null;
        }
    }

    public function hasPassword(): bool
    {
        return ! empty($this->encrypted_password);
    }

    public function toProxyUrl(): string
    {
        $auth = '';
        if ($this->username) {
            $pass = $this->getDecryptedPassword() ?? '';
            $auth = urlencode($this->username).':'.urlencode($pass).'@';
        }

        return sprintf('%s://%s%s:%d', $this->protocol, $auth, $this->host, $this->port);
    }
}
