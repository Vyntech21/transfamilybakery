<?php

use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('uploads and displays a promo photo and video together', function () {
    Storage::fake('public');
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->post(route('admin.promos.store'), [
        'title' => 'Promo Video',
        'image' => UploadedFile::fake()->image('promo.jpg'),
        'video' => UploadedFile::fake()->create('promo.mp4', 500, 'video/mp4'),
        'is_active' => '1',
    ])->assertRedirect(route('admin.promos.index'));

    $promo = Promo::query()->where('title', 'Promo Video')->firstOrFail();
    $this->assertModelExists($promo);
    Storage::disk('public')->assertExists($promo->image);
    Storage::disk('public')->assertExists($promo->video);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee($promo->image_url, false)
        ->assertSee($promo->video_url, false)
        ->assertSee('<video', false);

    $this->get(route('promo'))
        ->assertOk()
        ->assertSee($promo->image_url, false)
        ->assertSee($promo->video_url, false)
        ->assertSee('<video', false);
});

it('rejects unsupported promo video formats without storing the photo', function () {
    Storage::fake('public');
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->post(route('admin.promos.store'), [
        'title' => 'Promo File Salah',
        'image' => UploadedFile::fake()->image('promo.jpg'),
        'video' => UploadedFile::fake()->create('promo.mov', 500, 'video/quicktime'),
        'is_active' => '1',
    ])->assertSessionHasErrors('video');

    $this->assertDatabaseCount('promos', 0);
    Storage::disk('public')->assertEmpty();
});

it('removes promo photo and video when requested during update', function () {
    Storage::fake('public');
    Storage::disk('public')->put('promos/photo.jpg', 'photo');
    Storage::disk('public')->put('promos/video.mp4', 'video');
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $promo = Promo::query()->create([
        'title' => 'Promo Lama',
        'image' => 'promos/photo.jpg',
        'video' => 'promos/video.mp4',
    ]);

    $this->actingAs($admin)->put(route('admin.promos.update', $promo), [
        'title' => 'Promo Diperbarui',
        'remove_image' => '1',
        'remove_video' => '1',
    ])->assertRedirect(route('admin.promos.index'));

    $promo->refresh();
    expect($promo->image)->toBeNull();
    expect($promo->video)->toBeNull();
    Storage::disk('public')->assertMissing('promos/photo.jpg');
    Storage::disk('public')->assertMissing('promos/video.mp4');
});

it('deletes promo photo and video when deleting the promo', function () {
    Storage::fake('public');
    Storage::disk('public')->put('promos/photo.jpg', 'photo');
    Storage::disk('public')->put('promos/video.mp4', 'video');
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $promo = Promo::query()->create([
        'title' => 'Promo Dihapus',
        'image' => 'promos/photo.jpg',
        'video' => 'promos/video.mp4',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.promos.destroy', $promo))
        ->assertRedirect(route('admin.promos.index'));

    $this->assertModelMissing($promo);
    Storage::disk('public')->assertMissing('promos/photo.jpg');
    Storage::disk('public')->assertMissing('promos/video.mp4');
});
