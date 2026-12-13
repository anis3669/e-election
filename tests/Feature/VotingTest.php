<?php

use App\Models\Ballot;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use App\Models\VoterParticipation;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Schema;

function openElection(int $candidates = 2): array
{
    $election = Election::factory()->create();
    $cands = Candidate::factory()->count($candidates)->create(['election_id' => $election->id]);

    return [$election, $cands];
}

it('records a vote and returns a receipt', function () {
    [$election, $cands] = openElection();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('elections.vote', $election), ['candidate_id' => $cands[0]->id])
        ->assertRedirect(route('elections.show', $election))
        ->assertSessionHas('receipt')
        ->assertSessionHas('success');

    expect(VoterParticipation::count())->toBe(1)
        ->and(Ballot::where('candidate_id', $cands[0]->id)->count())->toBe(1);
});

it('keeps ballots anonymous: no link between voter and choice', function () {
    expect(Schema::hasColumn('ballots', 'user_id'))->toBeFalse()
        ->and(Schema::hasColumn('voter_participations', 'candidate_id'))->toBeFalse();
});

it('rejects a second vote in the same election', function () {
    [$election, $cands] = openElection();
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('elections.vote', $election), ['candidate_id' => $cands[0]->id]);
    $this->actingAs($user)
        ->post(route('elections.vote', $election), ['candidate_id' => $cands[1]->id])
        ->assertSessionHas('error');

    expect(Ballot::count())->toBe(1);
});

it('lets the same user vote in different elections', function () {
    [$e1, $c1] = openElection();
    [$e2, $c2] = openElection();
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('elections.vote', $e1), ['candidate_id' => $c1[0]->id]);
    $this->actingAs($user)->post(route('elections.vote', $e2), ['candidate_id' => $c2[0]->id]);

    expect(Ballot::count())->toBe(2);
});

it('blocks voting before an election opens, after it closes, or while unpublished', function (string $state) {
    $election = Election::factory()->{$state}()->create();
    $candidate = Candidate::factory()->create(['election_id' => $election->id]);

    $this->actingAs(User::factory()->create())
        ->post(route('elections.vote', $election), ['candidate_id' => $candidate->id])
        ->assertSessionHas('error');

    expect(Ballot::count())->toBe(0);
})->with(['upcoming', 'closed', 'draft']);

it('rejects a candidate from a different election', function () {
    [$election] = openElection();
    $other = Candidate::factory()->create();

    $this->actingAs(User::factory()->create())
        ->post(route('elections.vote', $election), ['candidate_id' => $other->id])
        ->assertSessionHas('error');

    expect(Ballot::count())->toBe(0);
});

it('requires a verified email when configured', function () {
    config(['election.require_verified_email' => true]);
    [$election, $cands] = openElection();

    $this->actingAs(User::factory()->unverified()->create())
        ->post(route('elections.vote', $election), ['candidate_id' => $cands[0]->id])
        ->assertSessionHas('error');

    expect(Ballot::count())->toBe(0);
});

it('enforces one vote per election at the database level', function () {
    [$election] = openElection();
    $user = User::factory()->create();
    $row = ['user_id' => $user->id, 'election_id' => $election->id, 'voted_on' => today()];

    VoterParticipation::create($row);

    // Even if two requests race past the app-level check, the unique index rejects the second.
    expect(fn () => VoterParticipation::create($row))->toThrow(UniqueConstraintViolationException::class);
});

it('hides results until the election is closed', function () {
    [$election] = openElection();
    $closed = Election::factory()->closed()->create();
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('elections.show', $election))
        ->assertInertia(fn ($page) => $page->where('results', null));

    $this->actingAs($user)->get(route('elections.show', $closed))
        ->assertInertia(fn ($page) => $page->has('results.total'));
});

it('confirms a receipt without revealing the choice', function () {
    [$election, $cands] = openElection();
    $this->actingAs(User::factory()->create())->post(route('elections.vote', $election), ['candidate_id' => $cands[0]->id]);
    $code = Ballot::first()->receipt_code;

    $this->get(route('receipt.show', ['code' => $code]))
        ->assertInertia(fn ($page) => $page->where('result.counted', true)->missing('result.candidate'));
});
