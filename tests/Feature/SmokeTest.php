<?php

declare(strict_types=1);

use App\Models\Article;
use App\Models\Umkm;
use App\Models\Tourism;
use App\Models\User;
use App\Models\Category;

beforeEach(function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
});

it('renders public home page without errors after seeding', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('UMKM Terunggulan')
        ->assertSee('Destinasi Pariwisata');
});

it('renders umkm index and show pages', function () {
    $this->get(route('umkm.index'))->assertOk();

    $umkm = Umkm::active()->inRandomOrder()->firstOrFail();
    $this->get(route('umkm.show', $umkm->slug))
        ->assertOk()
        ->assertSee(e($umkm->name))
        ->assertSee('Deskripsi');
});

it('renders tourism index and detail', function () {
    $this->get(route('tourism.index'))->assertOk();

    $t = Tourism::active()->inRandomOrder()->firstOrFail();
    $this->get(route('tourism.show', $t->slug))
        ->assertOk()
        ->assertSee(e($t->name));
});

it('renders articles index and detail with comments', function () {
    $this->get(route('articles.index'))->assertOk();

    $a = Article::published()->with('comments')->has('comments')->inRandomOrder()->firstOrFail();
    $this->get(route('articles.show', $a->slug))
        ->assertOk()
        ->assertSee(e($a->title));
});

it('filters umkm by search keyword', function () {
    $this->get(route('umkm.index', ['q' => 'kecamatan']))
        ->assertOk();
});

it('search page works across all models', function () {
    $this->get(route('search', ['q' => 'Kotim']))
        ->assertOk()
        ->assertSee('Hasil Pencarian');
});

it('api endpoints return json structure with meta object', function () {
    $this->getJson('/api/v1/umkm')
        ->assertOk()
        ->assertJsonStructure([
            'success',
            'data',
            'meta' => ['total', 'per_page', 'current_page', 'last_page', 'has_more'],
        ]);

    $this->getJson('/api/v1/tourism')->assertOk();
    $this->getJson('/api/v1/articles')->assertOk();
    $this->getJson('/api/v1/stats')->assertOk();
});

it('can run site stats artisan command', function () {
    $this->artisan('app:site-stats')
        ->assertExitCode(0)
        ->expectsOutputToContain('STATISTIK PORTAL LOKALKOTIM');
});
