<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessRequest extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const ROLES = [
        'club' => 'Club / academie',
        'antrenor' => 'Antrenor',
        'agent' => 'Agent / impresar',
        'jurnalist' => 'Jurnalist / creator de conținut',
        'parinte' => 'Părinte / jucător',
        'fan' => 'Pasionat de fotbal',
        'altul' => 'Altceva',
    ];

    protected $fillable = [
        'scout_id', 'name', 'email', 'organization', 'role',
        'player_interest', 'message', 'status', 'notes', 'handled_at', 'ip',
    ];

    protected function casts(): array
    {
        return ['handled_at' => 'datetime'];
    }

    public function scout(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scout_id');
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => '✅ Aprobată',
            self::STATUS_REJECTED => '❌ Respinsă',
            default => '🆕 Nouă',
        };
    }
}
