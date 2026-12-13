<?php

use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\ElectionController as AdminElectionController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public
Route::get('/', fn () => Inertia::render('Welcome', ['demo' => (bool) config('election.demo')]))->name('home');
Route::get('/verify-receipt', [ReceiptController::class, 'show'])->name('receipt.show');

// Voters
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('elections.index'))->name('dashboard');

    Route::get('/elections', [ElectionController::class, 'index'])->name('elections.index');
    Route::get('/elections/{election}', [ElectionController::class, 'show'])->name('elections.show');
    Route::post('/elections/{election}/vote', [VoteController::class, 'store'])
        ->middleware('throttle:vote')->name('elections.vote');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Administrators
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('elections', AdminElectionController::class)->except(['create', 'edit']);
    Route::get('elections/{election}/export', [AdminElectionController::class, 'export'])->name('elections.export');
    Route::post('elections/{election}/candidates', [CandidateController::class, 'store'])->name('candidates.store');
    Route::put('elections/{election}/candidates/{candidate}', [CandidateController::class, 'update'])->name('candidates.update');
    Route::delete('elections/{election}/candidates/{candidate}', [CandidateController::class, 'destroy'])->name('candidates.destroy');
});

require __DIR__.'/auth.php';
