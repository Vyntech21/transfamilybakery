<?php

use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders a fallback photo when an about gallery record has no image', function () {
    Photo::query()->create([
        'placement' => 'tentang_galeri',
        'caption' => 'Dari dapur kecil untuk Langkat',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $this->get('/tentang')
        ->assertOk()
        ->assertSee('images/tentang-1.webp', false);
});

it('keeps an uploaded about photo instead of replacing it with a fallback', function () {
    Photo::query()->create([
        'placement' => 'tentang_galeri',
        'caption' => 'Dari dapur kecil untuk Langkat',
        'image' => 'images/tentang-hero.webp',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $this->get('/tentang')
        ->assertOk()
        ->assertSee('images/tentang-hero.webp', false)
        ->assertDontSee('images/tentang-1.webp', false);
});

it('shows available cake photos instead of empty placeholders in the about story gallery', function () {
    $this->get('/tentang')
        ->assertOk()
        ->assertSee('images/kolase-2.webp', false)
        ->assertSee('images/kolase-3.webp', false)
        ->assertSee('images/tim-transfamily.webp', false)
        ->assertDontSee('data-parallax', false)
        ->assertDontSee('images/cerita-pemilik.webp', false);
});
