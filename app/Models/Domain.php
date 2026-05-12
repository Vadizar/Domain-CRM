<?php

namespace App\Models;

use Database\Factories\DomainFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Domain extends Model
{
    /** @use HasFactory<DomainFactory> */
    use HasFactory;

    public const METHOD_GET = 'GET';

    public const METHOD_HEAD = 'HEAD';

    public const METHODS = [
        self::METHOD_GET,
        self::METHOD_HEAD,
    ];

    protected $fillable = [
        'user_id',
        'name',
        'url',
        'check_interval_minutes',
        'timeout_seconds',
        'check_method',
        'is_active',
        'notify_on_failure',
        'next_check_at',
        'last_checked_at',
        'last_is_available',
        'last_status_code',
        'last_response_time_ms',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'notify_on_failure' => 'boolean',
            'next_check_at' => 'datetime',
            'last_checked_at' => 'datetime',
            'last_is_available' => 'boolean',
            'check_interval_minutes' => 'integer',
            'timeout_seconds' => 'integer',
            'last_status_code' => 'integer',
            'last_response_time_ms' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function checks(): HasMany
    {
        return $this->hasMany(DomainCheck::class);
    }

    public function latestCheck(): HasOne
    {
        return $this->hasOne(DomainCheck::class)->latestOfMany('checked_at');
    }
}
