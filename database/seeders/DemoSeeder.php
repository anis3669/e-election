<?php

namespace Database\Seeders;

use App\Models\Ballot;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** Idempotent-ish demo data for the public live demo. Re-run via `php artisan demo:reset`. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Demo Admin', 'admin@demo.test', 'admin'], ['Demo Voter', 'voter@demo.test', 'voter']] as [$name, $email, $role]) {
            $u = User::firstOrNew(['email' => $email]);
            $u->forceFill(['name' => $name, 'password' => Hash::make('password'), 'role' => $role, 'email_verified_at' => now()])->save();
        }

        $this->election('Student Council President 2026', now()->subDay(), now()->addDays(6), ['Aarav Sharma' => 'Unity', 'Mira Thapa' => 'Progress', 'Sanjay Rai' => 'Independent']);
        $this->election('Class Representative Vote', now()->addDays(2), now()->addDays(9), ['Priya K.' => 'Reform', 'Dev Patel' => 'Unity']);

        $closed = $this->election('Club Treasurer 2025', now()->subDays(10), now()->subDays(3), ['Nina Lama' => 'Progress', 'Omar Khan' => 'Unity', 'Lee Chen' => 'Independent']);
        if ($closed->ballots()->count() === 0) {
            foreach ($closed->candidates as $i => $candidate) {
                foreach (range(1, [18, 25, 11][$i] ?? 5) as $_) {
                    Ballot::create(['election_id' => $closed->id, 'candidate_id' => $candidate->id, 'receipt_code' => Str::upper(Str::random(12)), 'cast_on' => $closed->ends_at->subDays(rand(0, 5))]);
                }
            }
        }
    }

    private function election(string $title, $start, $end, array $candidates): Election
    {
        $election = Election::firstOrCreate(
            ['slug' => Str::slug($title)],
            ['title' => $title, 'description' => "Demo election: {$title}.", 'starts_at' => $start, 'ends_at' => $end, 'is_published' => true],
        );
        foreach ($candidates as $name => $party) {
            Candidate::firstOrCreate(['election_id' => $election->id, 'name' => $name], ['party' => $party, 'description' => "{$party} candidate.", 'manifesto' => 'Transparent, accountable, student-first.']);
        }

        return $election->load('candidates');
    }
}
