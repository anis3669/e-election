<?php

use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;

it('keeps non-admins out of the admin area', function () {
    $this->actingAs(User::factory()->create())->get('/admin/elections')->assertForbidden();
});

it('sends guests to the login page', function () {
    $this->get('/admin/elections')->assertRedirect('/login');
});

it('does not let a registering user pick their own role', function () {
    $this->post('/register', [
        'name' => 'Mallory', 'email' => 'm@example.com', 'role' => 'admin',
        'password' => 'password', 'password_confirmation' => 'password',
    ]);

    expect(User::where('email', 'm@example.com')->first()->isAdmin())->toBeFalse();
});

it('lets an admin create an election', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post('/admin/elections', [
            'title' => 'Board Chair', 'starts_at' => now()->addDay()->toDateTimeString(),
            'ends_at' => now()->addDays(3)->toDateTimeString(), 'is_published' => true,
        ])->assertRedirect();

    expect(Election::where('title', 'Board Chair')->exists())->toBeTrue();
});

it('rejects an election that ends before it starts', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post('/admin/elections', ['title' => 'Bad', 'starts_at' => now()->addDays(3)->toDateTimeString(), 'ends_at' => now()->addDay()->toDateTimeString()])
        ->assertSessionHasErrors('ends_at');
});

it('locks the ballot paper once voting has started', function () {
    $admin = User::factory()->admin()->create();
    $election = Election::factory()->create(); // already open

    $this->actingAs($admin)->post("/admin/elections/{$election->slug}/candidates", ['name' => 'Late Entry'])
        ->assertSessionHas('error');

    expect(Candidate::count())->toBe(0);
});

it('exports results only after closing', function () {
    $admin = User::factory()->admin()->create();
    $open = Election::factory()->create();
    $closed = Election::factory()->closed()->create();

    $this->actingAs($admin)->get("/admin/elections/{$open->slug}/export")->assertStatus(422);
    $this->actingAs($admin)->get("/admin/elections/{$closed->slug}/export")->assertOk();
});
