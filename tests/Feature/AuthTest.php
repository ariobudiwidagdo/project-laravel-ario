<?php

declare(strict_types=1);

use App\Models\User;

it('can access public home page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Portal UMKM & Pariwisata Kotim');
});

it('shows registration page', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSee('Daftar Akun');
});

it('can register a new user', function () {
    $this->post('/register', [
        'name'                  => 'Budi Santoso',
        'email'                 => 'budi@kotim.test',
        'password'              => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));

    expect(User::whereEmail('budi@kotim.test')->exists())->toBeTrue();
});

it('can login and access dashboard', function () {
    $user = User::factory()->create([
        'email'    => 'user@kotim.test',
        'password' => 'password',
    ]);

    $this->post('/login', [
        'email'    => 'user@kotim.test',
        'password' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee($user->name);
});
