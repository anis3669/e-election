<?php

namespace App\Services;

use App\Exceptions\VotingException;
use App\Models\AuditLog;
use App\Models\Ballot;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use App\Models\VoterParticipation;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VotingService
{
    /**
     * Cast one ballot. Returns the anonymous receipt code.
     *
     * Participation and ballot are written in ONE transaction, so we can never
     * end up with "marked as voted but no ballot" or the reverse. The unique
     * (user_id, election_id) index makes double-voting impossible even when two
     * requests race past the application-level checks.
     */
    public function cast(User $user, Election $election, Candidate $candidate): string
    {
        $this->assertEligible($user, $election, $candidate);

        $receipt = Str::upper(Str::random(12));

        try {
            DB::transaction(function () use ($user, $election, $candidate, $receipt) {
                VoterParticipation::create([
                    'user_id' => $user->id,
                    'election_id' => $election->id,
                    'voted_on' => today(),
                ]);

                Ballot::create([
                    'election_id' => $election->id,
                    'candidate_id' => $candidate->id,
                    'receipt_code' => $receipt,
                    'cast_on' => today(),
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            throw new VotingException('You have already voted in this election.');
        }

        // The audit trail records THAT a vote happened, deliberately not for whom.
        AuditLog::record('vote.cast', $user, $election);

        return $receipt;
    }

    private function assertEligible(User $user, Election $election, Candidate $candidate): void
    {
        if (config('election.require_verified_email') && ! $user->hasVerifiedEmail()) {
            throw new VotingException('Please verify your email address before voting.');
        }

        if (! $election->is_published || $election->status() === Election::UPCOMING) {
            throw new VotingException('This election has not opened yet.');
        }

        if ($election->isClosed()) {
            throw new VotingException('This election is closed.');
        }

        if ($candidate->election_id !== $election->id) {
            throw new VotingException('That candidate is not standing in this election.');
        }

        if (VoterParticipation::where('user_id', $user->id)->where('election_id', $election->id)->exists()) {
            throw new VotingException('You have already voted in this election.');
        }
    }

    public function hasVoted(User $user, Election $election): bool
    {
        return VoterParticipation::where('user_id', $user->id)->where('election_id', $election->id)->exists();
    }
}
