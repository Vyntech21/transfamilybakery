@use('App\Support\SiteData')
@use('App\Support\Wa')
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Oleh-Oleh Manis Khas Langkat') | TransFamily Bakery</title>
<meta name="description" content="@yield('description', 'Roti dan kue halal, fresh setiap hari. Oleh-oleh khas Langkat sejak 2010.')">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
@stack('head')
</head>
<body x-data="{ open: false }">
@includeIf('partials.promo-bar')

<header class="site-head">
 <div class="wrap nav">
  @php($logoUrl = SiteData::img('images/logo.webp'))
  <a href="{{ route('home') }}" class="brand {{ $logoUrl ? 'has-img' : '' }}" aria-label="Trans Family Bakery">
   @if ($logoUrl)<img class="brand-img" src="{{ $logoUrl }}" alt="Trans Family Bakery">@else TF @endif
  </a>
  <button class="burger" @click="open = !open" :aria-expanded="open" aria-label="Menu">☰</button>
  <nav class="menu" :class="{ open: open }">
   <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">Beranda</a>
   <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'on' : '' }}">Tentang</a>
   <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog') ? 'on' : '' }}">Katalog</a>
   <details class="nav-dropdown" @if (request()->routeIs('pesat')) open @endif>
    <summary class="{{ request()->routeIs('pesat') ? 'on' : '' }}">Layanan</summary>
    <div class="nav-submenu">
     <a href="{{ route('pesat') }}">Si PESAT</a>
     <a href="{{ route('katalog', ['kategori' => 'Cake Ulang Tahun']) }}">Kue Ulang Tahun</a>
     <a href="{{ route('katalog', ['kategori' => 'Oleh-Oleh & Hampers']) }}">Hampers &amp; Oleh-Oleh</a>
    </div>
   </details>
   <details class="nav-dropdown" @if (request()->routeIs('toko')) open @endif>
    <summary class="{{ request()->routeIs('toko') ? 'on' : '' }}">Toko</summary>
    <div class="nav-submenu">
     <a href="{{ route('toko') }}">Semua Outlet</a>
     <a href="{{ route('kontak') }}">Alamat &amp; Kontak</a>
    </div>
   </details>
   <a href="{{ route('artikel') }}" class="{{ request()->routeIs('artikel*') ? 'on' : '' }}">Artikel</a>
   <a href="{{ route('promo') }}" class="{{ request()->routeIs('promo') ? 'on' : '' }}">Promo</a>
   <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'on' : '' }}">Kontak</a>
   <a class="btn nav-cta" href="{{ Wa::link('Halo kak, saya mau pesan kuenya!') }}" target="_blank" rel="noopener">Pesan Kue</a>
  </nav>
 </div>
</header>

<main>@yield('content')</main>

<footer id="kontak" class="site-foot">
 <div class="wrap footer-main">
  <div class="footer-brand">
   @if ($logoUrl)<img class="footer-logo" src="{{ $logoUrl }}" alt="Trans Family Bakery">@endif
   <p>Oleh-oleh khas Langkat, dibuat fresh dan halal sejak 2010.</p>
   <strong>{{ SiteData::setting('address', 'Jl. KH. Zainul Arifin No.9, Kwala Bingai, Kec. Stabat, Kabupaten Langkat, Sumatera Utara 20811, Indonesia') }}</strong>
  </div>
  <div><h6>Produk</h6><a href="{{ route('katalog') }}">Lihat Katalog</a><a href="{{ route('promo') }}">Promo Terbaru</a><a href="{{ route('artikel') }}">Artikel Populer</a></div>
  <div><h6>Layanan</h6><a href="{{ route('pesat') }}">Si PESAT</a><a href="{{ route('toko') }}">Cari Outlet</a><a href="{{ route('kontak') }}">Hubungi Kami</a></div>
  <div><h6>Informasi</h6><p>Buka setiap hari<br>{{ SiteData::setting('hours', '07.30 – 22.30') }} WIB</p><div class="footer-social">
   <a href="{{ config('site.instagram') }}" target="_blank" rel="noopener">Instagram</a>
   <a href="{{ config('site.facebook') }}" target="_blank" rel="noopener">Facebook</a>
   <a href="{{ config('site.tiktok') }}" target="_blank" rel="noopener">TikTok</a>
  </div></div>
  <a class="btn footer-cta" href="{{ Wa::link('Halo kak, saya mau order kuenya.') }}" target="_blank" rel="noopener">Pesan Sekarang →</a>
 </div>
 <div class="copy">© {{ date('Y') }} TransFamily Bakery. All rights reserved.</div>
</footer>

<a class="wa-float" href="{{ Wa::link('Halo kak, saya mau pesan kuenya!') }}" target="_blank" rel="noopener" aria-label="Pesan via WhatsApp">✆ <span>Pesan via WhatsApp</span></a>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.8.1/dist/vanilla-tilt.min.js"></script>
<script src="{{ asset('js/site.js') }}"></script>
@stack('scripts')
</body>
</html>
