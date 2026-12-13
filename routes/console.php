<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('demo:reset', function () {
    $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
    $this->info('Demo data reset.');
})->purpose('Wipe and re-seed the public demo');

// Keep the public demo clean (enable only on the demo host).
if (config('election.demo')) {
    Schedule::command('demo:reset')->dailyAt('03:00');
}
