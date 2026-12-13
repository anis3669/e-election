<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = ['election_id', 'name', 'party', 'description', 'manifesto', 'photo_url'];

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    public function ballots(): HasMany
    {
        return $this->hasMany(Ballot::class);
    }
}
