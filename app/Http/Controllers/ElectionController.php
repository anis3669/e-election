<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Services\ResultsService;
use App\Services\VotingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ElectionController extends Controller
{
    public function __construct(private VotingService $voting, private ResultsService $results) {}

    public function index(Request $request): Response
    {
        $elections = Election::published()->orderByDesc('starts_at')->get()
            ->map(fn (Election $e) => [
                'slug' => $e->slug,
                'title' => $e->title,
                'description' => $e->description,
                'status' => $e->status(),
                'starts_at' => $e->starts_at->toIso8601String(),
                'ends_at' => $e->ends_at->toIso8601String(),
                'has_voted' => $this->voting->hasVoted($request->user(), $e),
            ]);

        return Inertia::render('Elections/Index', ['elections' => $elections]);
    }

    public function show(Request $request, Election $election): Response
    {
        abort_unless($election->is_published || $request->user()->isAdmin(), 404);

        return Inertia::render('Elections/Show', [
            'election' => [
                'slug' => $election->slug,
                'title' => $election->title,
                'description' => $election->description,
                'status' => $election->status(),
                'starts_at' => $election->starts_at->toIso8601String(),
                'ends_at' => $election->ends_at->toIso8601String(),
            ],
            'candidates' => $election->candidates->map->only('id', 'name', 'party', 'description', 'manifesto', 'photo_url'),
            'hasVoted' => $this->voting->hasVoted($request->user(), $election),
            // Results are only revealed after polls close, so early tallies cannot sway voters.
            'results' => $election->isClosed() ? $this->results->tally($election) : null,
        ]);
    }
}
