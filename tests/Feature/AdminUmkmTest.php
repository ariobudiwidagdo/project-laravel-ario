<?php

declare(strict_types=1);

use App\Models\Umkm;
use App\Models\Category;

it('blocks guest from accessing admin umkm panel', function () {
    $this->get(route('admin.umkm.index'))
        ->assertRedirect(route('login'));
});

it('blocks regular user from accessing admin umkm panel', function () {
    asUser()
        ->get(route('admin.umkm.index'))
        ->assertForbidden();
});

it('allows admin to access admin umkm panel', function () {
    asAdmin()
        ->get(route('admin.umkm.index'))
        ->assertOk()
        ->assertSee('Kelola UMKM');
});

it('allows editor to create an umkm', function () {
    $cat = Category::factory()->ofTypeUmkm()->create();

    asEditor()->post(route('admin.umkm.store'), [
        'name'          => 'Sate Makassar Pak RT',
        'category_id'   => $cat->id,
        'status'        => 'draft',
        'description'   => 'Sate ayam khas Makassar asli, bumbu kacang mantap.',
        'address'       => 'Jl. Kebon Jeruk No. 12',
        'city'          => 'Sangatta Utara',
        'price_range'   => 'Rp 15.000 - Rp 50.000',
    ])->assertSessionHasNoErrors();

    expect(Umkm::where('name', 'Sate Makassar Pak RT')->exists())->toBeTrue();
});

it('requires name when creating umkm via form request validation', function () {
    asEditor()->post(route('admin.umkm.store'), [
        'status' => 'draft',
    ])->assertSessionHasErrors(['name', 'category_id', 'description', 'address', 'city']);
});
