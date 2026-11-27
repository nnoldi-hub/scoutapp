<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Analysis extends Model
{
    public const STATUS_UPLOADED = 'uploaded';
    public const STATUS_TRANSCRIBING = 'transcribing';
    public const STATUS_ANALYZING = 'analyzing';
    public const STATUS_READY = 'ready';
    public const STATUS_FAILED = 'failed';

    protected $table = 'analyses';

    protected $fillable = [
        'player_id',
        'title',
        'audio_path',
        'audio_mime',
        'duration_seconds',
        'transcript',
        'summary',
        'ai_data',
        'status',
        'error_message',
        'transcribed_at',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'transcribed_at' => 'datetime',
            'ai_data' => 'array',
            'is_public' => 'boolean',
            'duration_seconds' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    /** True cât timp transcrierea/analiza rulează în fundal */
    public function isProcessing(): bool
    {
        return in_array($this->status, [
            self::STATUS_UPLOADED,
            self::STATUS_TRANSCRIBING,
            self::STATUS_ANALYZING,
        ], true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_UPLOADED => 'Audio salvat',
            self::STATUS_TRANSCRIBING => 'Se transcrie…',
            self::STATUS_ANALYZING => 'AI analizează…',
            self::STATUS_READY => 'Gata',
            self::STATUS_FAILED => 'Eroare',
            default => $this->status,
        };
    }

    public function durationLabel(): string
    {
        $seconds = (int) $this->duration_seconds;

        return sprintf('%02d:%02d', intdiv($seconds, 60), $seconds % 60);
    }
}
