<?php

namespace App\Http\Controllers;

use App\Exceptions\VotingException;
use App\Models\Candidate;
use App\Models\Election;
use App\Services\VotingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function store(Request $request, Election $election, VotingService $voting): RedirectResponse
    {
        $data = $request->validate(['candidate_id' => ['required', 'integer', 'exists:candidates,id']]);

        try {
            $receipt = $voting->cast($request->user(), $election, Candidate::findOrFail($data['candidate_id']));
        } catch (VotingException $e) {
            return redirect()->route('elections.show', $election)->with('error', $e->getMessage());
        }

        return redirect()->route('elections.show', $election)
            ->with('success', 'Your vote has been recorded.')
            ->with('receipt', $receipt);
    }
}
