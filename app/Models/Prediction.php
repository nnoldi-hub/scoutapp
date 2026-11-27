<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prediction extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'analysis_id',
        'player_id',
        'statement',
        'target_date',
        'status',
        'resolved_at',
        'resolution_note',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'target_date' => 'date',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function analysis(): BelongsTo
    {
        return $this->belongsTo(Analysis::class);
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    /* ---------- Filtre ---------- */

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /** În așteptare și cu termenul ajuns: trebuie verificate */
    public function scopeDue(Builder $query): Builder
    {
        return $query->pending()->whereNotNull('target_date')->whereDate('target_date', '<=', today());
    }

    public function scopeResolved(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_CONFIRMED, self::STATUS_FAILED]);
    }

    /* ---------- Ajutoare ---------- */

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isDue(): bool
    {
        return $this->isPending() && $this->target_date && $this->target_date->lte(today());
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => '✅ Confirmată',
            self::STATUS_FAILED => '❌ Ratată',
            default => $this->isDue() ? '⏰ De verificat' : '⏳ În așteptare',
        };
    }

    /**
     * Statistici pentru un utilizator: total, confirmate, ratate, precizie (%).
     * Precizia = confirmate / (confirmate + ratate). Cele în așteptare nu contează.
     */
    public static function statsFor(int $userId): array
    {
        $counts = static::forUser($userId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $confirmed = (int) ($counts[self::STATUS_CONFIRMED] ?? 0);
        $failed = (int) ($counts[self::STATUS_FAILED] ?? 0);
        $pending = (int) ($counts[self::STATUS_PENDING] ?? 0);
        $resolved = $confirmed + $failed;

        return [
            'total' => $confirmed + $failed + $pending,
            'pending' => $pending,
            'due' => static::forUser($userId)->due()->count(),
            'confirmed' => $confirmed,
            'failed' => $failed,
            'accuracy' => $resolved > 0 ? round($confirmed / $resolved * 100, 1) : null,
        ];
    }
}
