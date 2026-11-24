<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Support\SiteData;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'citaRasa' => SiteData::citaRasa(),
            'quotes' => SiteData::testimonials(),
            'best' => SiteData::bestSellers(),
            'products' => SiteData::products(),
            'outlets' => SiteData::outlets(),
            'articles' => array_slice(SiteData::articles(), 0, 3),
            'promos' => Promo::running()->limit(3)->get(),
        ]);
    }

    public function tentang(): View
    {
        return view('tentang', [
            'heroPhoto' => SiteData::img('images/tentang-hero.webp'),
            'cornerPhoto' => SiteData::img('images/tentang-pojok.webp'),
            'gallery' => SiteData::photos('tentang_galeri'),
            'story' => SiteData::photos('tentang_cerita'),
            'timeline' => SiteData::timeline(),
            'outletCount' => count(SiteData::outlets()),
        ]);
    }

    public function katalog(): View
    {
        return view('katalog', [
            'items' => SiteData::products(),
            'cats' => SiteData::categories(),
            'wa' => SiteData::wa(),
        ]);
    }

    public function pesat(): View
    {
        return view('si-pesat', [
            'best' => SiteData::bestSellers(),
            'layout' => config('site.bestseller_layout'),
            'area' => SiteData::setting('pesat_service_area', 'Stabat dan sekitarnya'),
            'hours' => SiteData::setting('pesat_order_hours', '09.00 – 16.30'),
        ]);
    }

    public function toko(): View
    {
        return view('toko', ['outlets' => SiteData::outlets()]);
    }

    public function artikel(): View
    {
        return view('artikel', [
            'articles' => SiteData::articles(),
            'cats' => SiteData::articleCategories(),
        ]);
    }

    public function artikelShow(string $slug): View
    {
        $articles = collect(SiteData::articles());
        $article = $articles->firstWhere('slug', $slug);
        abort_unless($article, 404);

        return view('artikel-show', [
            'a' => $article,
            'relatedArticles' => $articles->reject(fn (array $item) => $item['slug'] === $slug)->take(3),
        ]);
    }

    public function promo(): View
    {
        return view('promo', [
            'promos' => Promo::running()->get(),
            'endedPromos' => Promo::query()
                ->where('is_active', true)
                ->whereNotNull('ends_at')
                ->where('ends_at', '<', now())
                ->orderByDesc('ends_at')
                ->limit(6)
                ->get(),
        ]);
    }

    public function kontak(): View
    {
        return view('kontak', [
            'wa' => SiteData::wa(),
            'address' => SiteData::setting('address', 'Jl. KH. Zainul Arifin No.9, Kwala Bingai, Kec. Stabat, Kabupaten Langkat, Sumatera Utara 20811, Indonesia'),
            'hours' => SiteData::setting('hours', 'Senin – Minggu: 07.30 – 22.30'),
        ]);
    }
}
