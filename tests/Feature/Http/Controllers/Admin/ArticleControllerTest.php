<?php

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

describe('creating articles', function () {
    it('publishes an uploaded featured article on the public pages', function () {
        $this->travelTo(Carbon::parse('2026-01-01 12:00:00'));
        Storage::fake('public');

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $category = ArticleCategory::query()->create([
            'name' => 'Cerita',
            'slug' => 'cerita',
            'sort_order' => 1,
        ]);

        Article::query()->create([
            'title' => 'Artikel Lebih Baru',
            'slug' => 'artikel-lebih-baru',
            'published_at' => '2025-12-31 10:00:00',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Kisah Roti',
            'article_category_id' => $category->id,
            'excerpt' => 'Ringkasan artikel.',
            'body' => '<script>alert("x")</script>',
            'read_minutes' => 3,
            'is_featured' => '1',
            'image' => UploadedFile::fake()->image('artikel.jpg'),
        ]);

        $response->assertRedirect(route('admin.articles.index'));
        $article = Article::query()->where('title', 'Kisah Roti')->firstOrFail();
        $this->assertModelExists($article);
        expect($article->slug)->toBe('kisah-roti');
        expect($article->is_featured)->toBeTrue();
        expect($article->published_at->toDateTimeString())->toBe('2026-01-01 12:00:00');
        Storage::disk('public')->assertExists($article->image);

        $this->get(route('artikel'))
            ->assertOk()
            ->assertSeeInOrder(['Kisah Roti', 'Artikel Lebih Baru']);

        $this->get(route('artikel.show', $article->slug))
            ->assertOk()
            ->assertSee('storage/articles/', false)
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert("x")</script>', false);
    });

    it('keeps drafts and scheduled articles out of the public pages', function () {
        $this->travelTo(Carbon::parse('2026-01-01 12:00:00'));
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Artikel Draf',
            'body' => 'Belum untuk publik.',
            'publish_now' => '0',
            'is_featured' => '0',
        ])->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas('articles', [
            'title' => 'Artikel Draf',
            'published_at' => null,
        ]);

        Article::query()->create([
            'title' => 'Artikel Terjadwal',
            'slug' => 'artikel-terjadwal',
            'published_at' => '2026-01-02 10:00:00',
        ]);

        $this->get(route('artikel'))
            ->assertOk()
            ->assertDontSee('Artikel Draf')
            ->assertDontSee('Artikel Terjadwal')
            ->assertSee('Belum ada artikel yang dipublikasikan.');
        $this->get(route('artikel.show', 'artikel-draf'))->assertNotFound();
        $this->get(route('artikel.show', 'artikel-terjadwal'))->assertNotFound();
    });

    it('creates a unique slug when an article title is already used', function () {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        Article::query()->create([
            'title' => 'Roti Favorit',
            'slug' => 'roti-favorit',
        ]);

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Roti Favorit',
            'is_featured' => '0',
        ])->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas('articles', [
            'title' => 'Roti Favorit',
            'slug' => 'roti-favorit-2',
        ]);
    });

    it('requires an article title', function () {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)
            ->post(route('admin.articles.store'), ['title' => ''])
            ->assertSessionHasErrors([
                'title' => 'The title field is required.',
            ]);

        $this->assertDatabaseCount('articles', 0);
    });

    it('rejects non-image article uploads', function () {
        Storage::fake('public');
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Artikel Dengan File Salah',
            'image' => UploadedFile::fake()->create('artikel.txt', 1, 'text/plain'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('articles', 0);
        Storage::disk('public')->assertEmpty();
    });
});

describe('managing articles', function () {
    it('renders article management screens for admins', function () {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $article = Article::query()->create([
            'title' => 'Artikel Untuk Dikelola',
            'slug' => 'artikel-untuk-dikelola',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.articles.index'))
            ->assertOk()
            ->assertSee('Artikel Untuk Dikelola');
        $this->get(route('admin.articles.create'))
            ->assertOk()
            ->assertSee('Judul artikel')
            ->assertSee('Terbitkan sekarang')
            ->assertSee('checked', false);
        $this->get(route('admin.articles.edit', $article))
            ->assertOk()
            ->assertSee('Artikel Untuk Dikelola');
    });

    it('publishes a scheduled article immediately when requested', function () {
        $this->travelTo(Carbon::parse('2026-01-01 12:00:00'));
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $article = Article::query()->create([
            'title' => 'Artikel Terjadwal',
            'slug' => 'artikel-terjadwal',
            'published_at' => '2026-01-02 10:00:00',
        ]);

        $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'published_at' => '2026-01-02T10:00',
            'publish_now' => '1',
            'is_featured' => '0',
        ])->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        expect($article->published_at->toDateTimeString())->toBe('2026-01-01 12:00:00');

        $this->get(route('artikel'))
            ->assertOk()
            ->assertSee($article->title);
    });

    it('allows admins to remove an article image while editing', function () {
        Storage::fake('public');
        Storage::disk('public')->put('articles/cover.jpg', 'image');
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $article = Article::query()->create([
            'title' => 'Artikel Lama',
            'slug' => 'artikel-lama',
            'image' => 'articles/cover.jpg',
        ]);

        $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'title' => 'Artikel Diperbarui',
            'remove_image' => '1',
            'is_featured' => '0',
        ])->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        expect($article->title)->toBe('Artikel Diperbarui');
        expect($article->image)->toBeNull();
        Storage::disk('public')->assertMissing('articles/cover.jpg');
    });

    it('deletes an article and its uploaded image', function () {
        Storage::fake('public');
        Storage::disk('public')->put('articles/cover.jpg', 'image');
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $article = Article::query()->create([
            'title' => 'Artikel Dihapus',
            'slug' => 'artikel-dihapus',
            'image' => 'articles/cover.jpg',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));

        $this->assertModelMissing($article);
        Storage::disk('public')->assertMissing('articles/cover.jpg');
    });

    it('redirects guests away from article management', function () {
        $this->get(route('admin.articles.index'))
            ->assertRedirect(route('login'));
    });

    it('forbids authenticated non-admins from managing articles', function () {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.articles.index'))
            ->assertForbidden();
    });
});
