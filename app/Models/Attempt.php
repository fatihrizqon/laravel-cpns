<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attempt extends Model
{
    use ModelTrait;

    public const ONGOING = 'ongoing';
    public const SUBMITTED = 'submitted';
    public const EXPIRED = 'expired';

    protected $fillable = [
        'user_id', 'package_id', 'started_at', 'expires_at', 'finished_at',
        'status', 'score_total', 'max_score', 'is_passed',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'finished_at' => 'datetime',
            'is_passed' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class)->orderBy('position');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(AttemptScore::class);
    }

    public function isOngoing(): bool
    {
        return $this->status === self::ONGOING;
    }

    public function secondsLeft(): int
    {
        return max(0, (int) now()->diffInSeconds($this->expires_at, false));
    }
}
