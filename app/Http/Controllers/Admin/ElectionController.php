<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Election;
use App\Services\ResultsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ElectionController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'is_published' => ['boolean'],
        ];
    }

    public function index(): Response
    {
        return Inertia::render('Admin/Elections/Index', [
            'tz' => config('app.timezone'),
            'elections' => Election::withCount(['candidates', 'participations'])->latest()->get()
                ->map(fn ($e) => $e->only('id', 'slug', 'title', 'starts_at', 'ends_at', 'is_published', 'candidates_count', 'participations_count') + ['status' => $e->status()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $election = Election::create($request->validate($this->rules()));
        AuditLog::record('election.created', $request->user(), $election);

        return redirect()->route('admin.elections.show', $election)->with('success', 'Election created.');
    }

    public function show(Election $election, ResultsService $results): Response
    {
        return Inertia::render('Admin/Elections/Show', [
            'election' => $election->only('id', 'slug', 'title', 'description', 'is_published') + [
                'starts_at' => $election->starts_at->format('Y-m-d\TH:i'),
                'ends_at' => $election->ends_at->format('Y-m-d\TH:i'),
                'status' => $election->status(),
            ],
            'tz' => config('app.timezone'),
            'candidates' => $election->candidates,
            'tally' => $results->tally($election), // admins see live turnout for operations
            'locked' => $election->starts_at->isPast(),
            'audit' => AuditLog::where('subject_type', Election::class)->where('subject_id', $election->id)
                ->latest('id')->limit(25)->get(['action', 'user_id', 'created_at']),
        ]);
    }

    public function update(Request $request, Election $election): RedirectResponse
    {
        $data = $request->validate($this->rules());

        // Once voting has begun, schedule changes could be used to manipulate the outcome.
        if ($election->starts_at->isPast() && ($data['starts_at'] != $election->starts_at || $data['ends_at'] != $election->ends_at)) {
            return back()->with('error', 'The schedule is locked once voting has started.');
        }

        $election->update($data);
        AuditLog::record('election.updated', $request->user(), $election);

        return back()->with('success', 'Election updated.');
    }

    public function destroy(Request $request, Election $election): RedirectResponse
    {
        if ($election->ballots()->exists()) {
            return back()->with('error', 'An election with ballots cannot be deleted.');
        }

        AuditLog::record('election.deleted', $request->user(), $election, ['title' => $election->title]);
        $election->delete();

        return redirect()->route('admin.elections.index')->with('success', 'Election deleted.');
    }

    public function export(Request $request, Election $election, ResultsService $results): StreamedResponse
    {
        abort_unless($election->isClosed(), 422, 'Results can only be exported after the election closes.');
        AuditLog::record('results.exported', $request->user(), $election);
        $tally = $results->tally($election);

        return response()->streamDownload(function () use ($tally) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Candidate', 'Party', 'Votes', 'Percent']);
            foreach ($tally['candidates'] as $c) {
                fputcsv($out, [$c['name'], $c['party'], $c['votes'], $c['percent']]);
            }
            fclose($out);
        }, "results-{$election->slug}.csv", ['Content-Type' => 'text/csv']);
    }
}
