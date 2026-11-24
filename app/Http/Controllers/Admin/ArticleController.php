<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('admin.articles.index', [
            'articles' => Article::with('category')->latest('updated_at')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.create', [
            'article' => new Article,
            'categories' => ArticleCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);
        $article = new Article($data);
        $article->slug = $this->uniqueSlug($data['title']);

        $image = $request->file('image');
        if ($image instanceof UploadedFile) {
            $article->image = $this->storeImage($image);
        }

        $article->save();

        return redirect()->route('admin.articles.index')->with('ok', 'Artikel dibuat.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', [
            'article' => $article,
            'categories' => ArticleCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validated($request);
        $article->fill($data);
        $article->slug = $this->uniqueSlug($data['title'], $article);

        $previousImage = null;
        $image = $request->file('image');
        if ($image instanceof UploadedFile) {
            $previousImage = $article->image;
            $article->image = $this->storeImage($image);
        } elseif ($request->boolean('remove_image')) {
            $previousImage = $article->image;
            $article->image = null;
        }

        $article->save();
        $this->deleteStoredImage($previousImage);

        return redirect()->route('admin.articles.index')->with('ok', 'Artikel diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $image = $article->image;
        $article->delete();
        $this->deleteStoredImage($image);

        return redirect()->route('admin.articles.index')->with('ok', 'Artikel dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $publishByDefault = false): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'article_category_id' => ['nullable', 'integer', 'exists:article_categories,id'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'read_minutes' => ['nullable', 'integer', 'min:1', 'max:120'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
            'publish_now' => ['sometimes', 'boolean'],
            'remove_image' => ['sometimes', 'boolean'],
        ]);

        $publishNow = $request->has('publish_now')
            ? $request->boolean('publish_now')
            : $publishByDefault;

        $data['published_at'] = $publishNow ? now() : ($data['published_at'] ?? null);
        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['image'], $data['publish_now'], $data['remove_image']);

        return $data;
    }

    private function uniqueSlug(string $title, ?Article $article = null): string
    {
        $baseSlug = Str::slug($title) ?: 'artikel';
        $slug = $baseSlug;
        $suffix = 2;

        while ($this->slugExists($slug, $article)) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function slugExists(string $slug, ?Article $article): bool
    {
        $query = Article::query()->where('slug', $slug);

        if ($article?->exists) {
            $query->where('id', '!=', $article->getKey());
        }

        return $query->exists();
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->store('articles', 'public');

        if (! $path) {
            throw new RuntimeException('Gambar artikel gagal disimpan.');
        }

        return $path;
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && Str::startsWith($path, 'articles/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
