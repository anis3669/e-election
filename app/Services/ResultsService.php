<?php

namespace App\Services;

use App\Models\Election;

class ResultsService
{
    /** @return array{total:int, turnout:int, candidates:array<int,array>, winners:array<int,string>} */
    public function tally(Election $election): array
    {
        $candidates = $election->candidates()->withCount('ballots')->get();
        $total = $candidates->sum('ballots_count');
        $max = $candidates->max('ballots_count') ?? 0;

        return [
            'total' => $total,
            'turnout' => $election->participations()->count(),
            'candidates' => $candidates
                ->sortByDesc('ballots_count')->values()
                ->map(fn ($c) => [
                    'id' => $c->id,
                    'name' => $c->name,
                    'party' => $c->party,
                    'votes' => $c->ballots_count,
                    'percent' => $total ? round($c->ballots_count / $total * 100, 1) : 0.0,
                ])->all(),
            // Ties are reported honestly as multiple winners instead of picking one arbitrarily.
            'winners' => $max > 0 ? $candidates->where('ballots_count', $max)->pluck('name')->values()->all() : [],
        ];
    }
}
