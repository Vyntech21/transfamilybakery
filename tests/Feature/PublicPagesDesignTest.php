<?php

use App\Models\Article;
use App\Models\Promo;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\PromoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders every public page in the site navigation', function () {
    foreach (['home', 'tentang', 'katalog', 'pesat', 'toko', 'artikel', 'promo', 'kontak'] as $route) {
        $this->get(route($route))->assertOk();
    }
});

it('shows seeded articles on the public listing and detail pages', function () {
    $this->seed(ContentSeeder::class);

    $articles = Article::published()->get();
    $article = $articles->firstOrFail();
    $this->assertDatabaseCount('articles', 10);

    $this->get(route('artikel'))
        ->assertOk()
        ->assertSee($article->title)
        ->assertSee($articles->last()->title)
        ->assertDontSee('Paling Banyak Dibaca')
        ->assertDontSee('Cari artikel...')
        ->assertDontSee('Judul Artikel');

    $this->get(route('artikel.show', $article->slug))
        ->assertOk()
        ->assertSee($article->title);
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

it('keeps the sample promo available to admins without publishing it', function () {
    $this->seed(PromoSeeder::class);

    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)
        ->get(route('admin.promos.index'))
        ->assertOk()
        ->assertSee('Contoh Promo: Paket Manis Akhir Pekan')
        ->assertSee('Demo Promo Foto - Ganti Sebelum Diaktifkan')
        ->assertSee('Demo Promo Video - Ganti Sebelum Diaktifkan')
        ->assertSee('Foto tersedia')
        ->assertSee('Video tersedia');

    $imagePromo = Promo::query()->where('title', 'Demo Promo Foto - Ganti Sebelum Diaktifkan')->firstOrFail();
    $videoPromo = Promo::query()->where('title', 'Demo Promo Video - Ganti Sebelum Diaktifkan')->firstOrFail();

    $this->get(route('admin.promos.edit', $imagePromo))
        ->assertOk()
        ->assertSee($imagePromo->image_url, false);
    $this->get(route('admin.promos.edit', $videoPromo))
        ->assertOk()
        ->assertSee($videoPromo->video_url, false)
        ->assertSee('<video', false);

    $this->get(route('promo'))
        ->assertOk()
        ->assertDontSee('Contoh Promo: Paket Manis Akhir Pekan')
        ->assertDontSee('Demo Promo Foto - Ganti Sebelum Diaktifkan')
        ->assertDontSee('Demo Promo Video - Ganti Sebelum Diaktifkan');
});

it('renders the WhatsApp contact form with the configured contact number', function () {
    config(['site.wa' => '6281234567890']);

    $this->get(route('kontak'))
        ->assertOk()
        ->assertSee('Kirim Pesan')
        ->assertSee('x-data="contactForm(\'6281234567890\')"', false);
});
