<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the product category photo when an active catalog item has no image', function () {
    $category = Category::query()->create([
        'name' => 'Khas Langkat',
        'slug' => 'khas-langkat',
        'sort_order' => 1,
    ]);

    Product::query()->create([
        'category_id' => $category->id,
        'name' => 'Rolling Durian',
        'slug' => 'rolling-durian',
        'is_active' => true,
    ]);

    $this->get('/katalog')
        ->assertOk()
        ->assertSee('produk-khas-langkat.webp');
});
