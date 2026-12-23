<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AdminOtpCode extends Model
{
    protected $fillable = [
        'email',
        'browser_hash',
        'code_hash',
        'expires_at',
        'attempts',
        'consumed_at',
    ];

    protected $hidden = ['browser_hash', 'code_hash'];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'consumed_at' => 'datetime',
        ];
    }

    /**
     * Codes that can still be used to sign in.
     *
     * @param  Builder<AdminOtpCode>  $query
     */
    public function scopeUsable(Builder $query): void
    {
        $query->whereNull('consumed_at')->where('expires_at', '>', now());
    }
}
