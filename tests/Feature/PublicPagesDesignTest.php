<?php

use App\Models\Promo;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders every public page in the site navigation', function () {
    foreach (['home', 'tentang', 'katalog', 'pesat', 'toko', 'artikel', 'promo', 'kontak'] as $route) {
        $this->get(route($route))->assertOk();
    }
});

it('shows only running promos in the promo page and lists expired promos separately', function () {
    Promo::query()->create([
        'title' => 'Promo Sedang Tayang',
        'is_active' => true,
        'starts_at' => now()->subDay(),
        'ends_at' => now()->addDay(),
    ]);
    Promo::query()->create([
        'title' => 'Promo Sudah Selesai',
        'is_active' => true,
        'ends_at' => now()->subDay(),
    ]);
    Promo::query()->create([
        'title' => 'Promo Belum Dimulai',
        'is_active' => true,
        'starts_at' => now()->addDay(),
        'ends_at' => now()->addDays(2),
    ]);
    Promo::query()->create([
        'title' => 'Promo Nonaktif',
        'is_active' => false,
        'ends_at' => now()->addDay(),
    ]);

    $this->get(route('promo'))
        ->assertOk()
        ->assertSee('Promo Sedang Tayang')
        ->assertSee('Promo Sudah Selesai')
        ->assertDontSee('Promo Belum Dimulai')
        ->assertDontSee('Promo Nonaktif');
});

it('renders the WhatsApp contact form with the configured contact number', function () {
    config(['site.wa' => '6281234567890']);

    $this->get(route('kontak'))
        ->assertOk()
        ->assertSee('Kirim Pesan')
        ->assertSee('x-data="contactForm(\'6281234567890\')"', false);
});
