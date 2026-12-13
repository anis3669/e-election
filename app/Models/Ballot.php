<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** An anonymous vote. Intentionally has no relation to User. */
class Ballot extends Model
{
    public $timestamps = false;

    protected $fillable = ['election_id', 'candidate_id', 'receipt_code', 'cast_on'];

    protected function casts(): array
    {
        return ['cast_on' => 'date'];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }
}
