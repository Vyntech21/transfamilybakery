<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class PromoController extends Controller
{
    public function index(): View
    {
        return view('admin.promos.index', [
            'promos' => Promo::orderByDesc('is_active')->orderBy('sort_order')->orderByDesc('id')->get(),
            'running' => Promo::running()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.promos.create', ['promo' => new Promo(['is_active' => false])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $image = $request->file('image');
        if ($image instanceof UploadedFile) {
            $data['image'] = $this->storeMedia($image);
        }

        $video = $request->file('video');
        if ($video instanceof UploadedFile) {
            $data['video'] = $this->storeMedia($video);
        }

        Promo::create($data);

        return redirect()->route('admin.promos.index')->with('ok', 'Promo dibuat.');
    }

    public function edit(Promo $promo): View
    {
        return view('admin.promos.edit', ['promo' => $promo]);
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $data = $this->validated($request);
        $previousImage = null;
        $previousVideo = null;

        $image = $request->file('image');
        if ($image instanceof UploadedFile) {
            $previousImage = $promo->image;
            $data['image'] = $this->storeMedia($image);
        } elseif ($request->boolean('remove_image') && $promo->image) {
            $previousImage = $promo->image;
            $data['image'] = null;
        }

        $video = $request->file('video');
        if ($video instanceof UploadedFile) {
            $previousVideo = $promo->video;
            $data['video'] = $this->storeMedia($video);
        } elseif ($request->boolean('remove_video') && $promo->video) {
            $previousVideo = $promo->video;
            $data['video'] = null;
        }

        $promo->update($data);
        $this->deleteStoredMedia($previousImage);
        $this->deleteStoredMedia($previousVideo);

        return redirect()->route('admin.promos.index')->with('ok', 'Promo diperbarui.');
    }

    public function toggle(Promo $promo): RedirectResponse
    {
        $promo->update(['is_active' => ! $promo->is_active]);

        return back()->with('ok', $promo->is_active ? 'Promo diaktifkan.' : 'Promo dinonaktifkan.');
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        $image = $promo->image;
        $video = $promo->video;
        $promo->delete();
        $this->deleteStoredMedia($image);
        $this->deleteStoredMedia($video);

        return redirect()->route('admin.promos.index')->with('ok', 'Promo dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'discount_label' => ['nullable', 'string', 'max:40'],
            'badge' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'extensions:mp4,webm', 'max:2048'],
            'cta_url' => ['nullable', 'url', 'max:255'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['boolean'],
            'show_in_bar' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'remove_image' => ['sometimes', 'boolean'],
            'remove_video' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_bar'] = $request->boolean('show_in_bar');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        unset($data['image'], $data['video'], $data['remove_image'], $data['remove_video']);

        return $data;
    }

    private function storeMedia(UploadedFile $file): string
    {
        $path = $file->store('promos', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('File media promo gagal disimpan.');
        }

        return $path;
    }

    private function deleteStoredMedia(?string $path): void
    {
        if ($path && Str::startsWith($path, 'promos/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
