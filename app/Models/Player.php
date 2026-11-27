<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Player extends Model
{
    public const POSITIONS = [
        'Portar',
        'Fundaș central',
        'Fundaș stânga',
        'Fundaș dreapta',
        'Mijlocaș defensiv',
        'Mijlocaș central',
        'Mijlocaș ofensiv',
        'Extremă stânga',
        'Extremă dreapta',
        'Atacant',
    ];

    public const FEET = ['drept', 'stâng', 'ambele'];

    protected $fillable = [
        'name',
        'birth_date',
        'nationality',
        'position',
        'club',
        'league',
        'foot',
        'height_cm',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'height_cm' => 'integer',
        ];
    }

    /** URL-uri frumoase: /jucatori/jamal-musiala */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::creating(function (Player $player) {
            $player->slug = static::uniqueSlug($player->name);
        });
    }

    public static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'jucator';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function analyses(): HasMany
    {
        return $this->hasMany(Analysis::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function age(): ?int
    {
        return $this->birth_date?->age;
    }

    /** Inițialele pentru avatar (ex: Jamal Musiala → JM) */
    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    /** Rând scurt: „Mijlocaș ofensiv · Bayern München · 23 ani” */
    public function subtitle(): string
    {
        return collect([
            $this->position,
            $this->club,
            $this->age() ? $this->age().' ani' : null,
        ])->filter()->implode(' · ');
    }
}
