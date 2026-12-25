<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Election extends Model
{
    use HasFactory;

    public const UPCOMING = 'upcoming';

    public const OPEN = 'open';

    public const CLOSED = 'closed';

    protected $fillable = ['title', 'slug', 'description', 'starts_at', 'ends_at', 'is_published'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Election $election) {
            $election->slug ??= Str::slug($election->title).'-'.Str::lower(Str::random(5));
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class)->orderBy('name');
    }

    public function ballots(): HasMany
    {
        return $this->hasMany(Ballot::class);
    }

    public function participations(): HasMany
    {
        return $this->hasMany(VoterParticipation::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /** upcoming | open | closed — derived from the clock, never stored, so it cannot go stale. */
    public function status(): string
    {
        return match (true) {
            now()->lt($this->starts_at) => self::UPCOMING,
            now()->gt($this->ends_at) => self::CLOSED,
            default => self::OPEN,
        };
    }

    public function isOpen(): bool
    {
        return $this->is_published && $this->status() === self::OPEN;
    }

    public function isClosed(): bool
    {
        return $this->status() === self::CLOSED;
    }
}
