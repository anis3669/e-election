<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\Election;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'party' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:300'],
            'manifesto' => ['nullable', 'string', 'max:5000'],
            'photo_url' => ['nullable', 'url', 'max:500'],
        ];
    }

    private function guard(Election $election): ?RedirectResponse
    {
        // The ballot paper must not change once voters can see it.
        return $election->starts_at->isPast()
            ? back()->with('error', 'Candidates are locked once voting has started.')
            : null;
    }

    public function store(Request $request, Election $election): RedirectResponse
    {
        if ($locked = $this->guard($election)) {
            return $locked;
        }

        $candidate = $election->candidates()->create($request->validate($this->rules()));
        AuditLog::record('candidate.created', $request->user(), $candidate);

        return back()->with('success', 'Candidate added.');
    }

    public function update(Request $request, Election $election, Candidate $candidate): RedirectResponse
    {
        abort_unless($candidate->election_id === $election->id, 404);
        if ($locked = $this->guard($election)) {
            return $locked;
        }

        $candidate->update($request->validate($this->rules()));
        AuditLog::record('candidate.updated', $request->user(), $candidate);

        return back()->with('success', 'Candidate updated.');
    }

    public function destroy(Request $request, Election $election, Candidate $candidate): RedirectResponse
    {
        abort_unless($candidate->election_id === $election->id, 404);
        if ($locked = $this->guard($election)) {
            return $locked;
        }

        AuditLog::record('candidate.deleted', $request->user(), $candidate, ['name' => $candidate->name]);
        $candidate->delete();

        return back()->with('success', 'Candidate removed.');
    }
}
