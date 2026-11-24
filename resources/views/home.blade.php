@use('App\Support\SiteData')
@use('App\Support\Wa')
@extends('layouts.site')
@section('title', 'Oleh-Oleh Manis Khas Langkat')
@section('description', 'Roti dan kue halal, fresh setiap hari. Oleh-oleh khas Langkat sejak 2010.')

@section('content')
<section class="home-hero">
 <div class="wrap home-hero-grid">
  <div class="home-hero-copy">
   <span class="hero-kicker"><span></span> Sejak 2010 · Langkat</span>
   <h1>Oleh-Oleh <span>Khas Langkat</span></h1>
   <p class="home-hero-subtitle">Halal dan selalu fresh</p>
   <p class="home-hero-description">Roti dan kue dibuat dengan sepenuh hati untuk menemani momen istimewa keluarga. Temukan rasa favoritmu dan pesan dengan mudah.</p>
   <div class="hero-actions">
    <a class="btn" href="{{ route('katalog') }}">Jelajahi Katalog <span>→</span></a>
    <a class="btn ghost" href="{{ route('pesat') }}">Kenali Si PESAT</a>
   </div>
   <div class="trust-badges">
    <span><b>✓</b> Halal</span><span><b>✦</b> Fresh setiap hari</span><span><b>⌖</b> 6 outlet</span>
   </div>
  </div>
  <div class="home-hero-art">
   <div class="hero-image-frame"><img src="{{ asset('images/produk-kue-ultah.webp') }}" alt="Kue Trans Family Bakery"></div>
   <div class="hero-float-card hero-float-top"><span class="hero-float-icon">✦</span><span><b>Fresh setiap hari</b><small>Dibuat dengan sepenuh hati</small></span></div>
   <div class="hero-float-card hero-float-bottom"><img src="{{ asset('images/produk-khas-langkat.webp') }}" alt=""><span><b>Rasa khas Langkat</b><small>Favorit untuk oleh-oleh</small></span></div>
   <span class="hero-sunburst" aria-hidden="true">ENAK<br>BUAT<br>BERBAGI</span>
  </div>
 </div>
</section>

<section class="benefit-marquee" aria-label="Keunggulan Trans Family Bakery">
 <div class="benefit-track"><span>HALAL</span><i>✦</i><span>FRESH SETIAP HARI</span><i>✦</i><span>SEJAK 2010</span><i>✦</i><span>ANTAR STABAT</span><i>✦</i><span>HALAL</span><i>✦</i><span>FRESH SETIAP HARI</span><i>✦</i><span>SEJAK 2010</span><i>✦</i><span>ANTAR STABAT</span></div>
</section>

<section class="sec wrap">
 <div class="section-heading">
  <div class="eyebrow">Temukan Favoritmu</div>
  <h2 class="h2">Belanja Sesuai Selera</h2>
  <p class="lead">Pilih kategori dan temukan sesuatu yang pas untuk hari ini.</p>
 </div>
 <div class="shop-categories">
  <a class="shop-category category-blue" href="{{ route('katalog', ['kategori' => 'Roti Jadul & Tradisional']) }}">
   <span class="category-number">01</span><img src="{{ asset('images/produk-roti-jadul.webp') }}" alt="Roti jadul dan tradisional" loading="lazy">
   <div><h3>Roti Jadul</h3><span>Rasa klasik, selalu dirindukan</span><b>Lihat pilihan →</b></div>
  </a>
  <a class="shop-category category-yellow" href="{{ route('katalog', ['kategori' => 'Cake Ulang Tahun']) }}">
   <span class="category-number">02</span><img src="{{ asset('images/produk-kue-ultah.webp') }}" alt="Kue ulang tahun" loading="lazy">
   <div><h3>Kue &amp; Cake</h3><span>Untuk momen spesial keluarga</span><b>Lihat pilihan →</b></div>
  </a>
  <a class="shop-category category-red" href="{{ route('katalog', ['kategori' => 'Khas Langkat']) }}">
   <span class="category-number">03</span><img src="{{ asset('images/produk-khas-langkat.webp') }}" alt="Oleh-oleh khas Langkat" loading="lazy">
   <div><h3>Khas Langkat</h3><span>Oleh-oleh dengan cita rasa lokal</span><b>Lihat pilihan →</b></div>
  </a>
  <a class="shop-category category-cream" href="{{ route('katalog', ['kategori' => 'Oleh-Oleh & Hampers']) }}">
   <span class="category-number">04</span><img src="{{ asset('images/produk-hampers.webp') }}" alt="Hampers dan oleh-oleh" loading="lazy">
   <div><h3>Hampers</h3><span>Hadiah manis untuk orang tersayang</span><b>Lihat pilihan →</b></div>
  </a>
 </div>
</section>

@include('partials.promo-section', ['promos' => $promos])

<section class="sec best-seller-section">
 <div class="wrap">
  <div class="section-heading section-heading-row">
   <div><div class="eyebrow">Pilihan Favorit Pelanggan</div><h2 class="h2">Paling Banyak Dipesan</h2><p class="lead">Kenali produk yang paling sering menjadi pilihan.</p></div>
   <a class="more" href="{{ route('katalog') }}">Semua produk →</a>
  </div>
  <div class="swiper sw home-best-sellers" data-swiper='{"slidesPerView":1.4,"spaceBetween":16,"grabCursor":true,"breakpoints":{"560":{"slidesPerView":2},"850":{"slidesPerView":3},"1120":{"slidesPerView":4}}}'>
   <div class="swiper-wrapper">
    @foreach (array_slice($best, 0, 8) as $p)
     <div class="swiper-slide">@include('partials.best-card', ['p' => $p])</div>
    @endforeach
   </div>
   <button class="swiper-button-prev" aria-label="Produk sebelumnya"></button>
   <button class="swiper-button-next" aria-label="Produk berikutnya"></button>
   <div class="swiper-pagination"></div>
  </div>
 </div>
</section>

<section class="sec wrap">
 <div class="section-heading">
  <div class="eyebrow">Alasan untuk Kembali</div><h2 class="h2">Kenapa Trans Family?</h2>
  <p class="lead">Rasa yang dijaga, bahan yang dipilih, dan pelayanan dari hati.</p>
 </div>
 <div class="bento-grid">
  <article class="bento-card bento-main"><span class="bento-symbol">✓</span><div><span class="eyebrow">01 / Kualitas</span><h3>Halal &amp; Fresh</h3><p>Produk dibuat dari bahan pilihan dan disiapkan segar setiap hari.</p></div></article>
  <article class="bento-card bento-blue"><span class="bento-symbol">✦</span><div><span class="eyebrow">02 / Pilihan</span><h3>Varian Lengkap</h3><p>Dari resep klasik sampai kreasi modern.</p></div></article>
  <article class="bento-card bento-yellow"><span class="bento-symbol">15</span><div><span class="eyebrow">03 / Pengalaman</span><h3>Dipercaya sejak 2010</h3><p>Menemani momen keluarga di Langkat dan sekitarnya.</p></div></article>
  <article class="bento-card"><span class="bento-symbol">♡</span><div><span class="eyebrow">04 / Bahan</span><h3>Tanpa Pengawet</h3><p>Dibuat dengan perhatian pada mutu dan rasa.</p></div></article>
  <article class="bento-card bento-red"><span class="bento-symbol">☺</span><div><span class="eyebrow">05 / Pelayanan</span><h3>Sepenuh Hati</h3><p>Setiap pesanan disiapkan dengan teliti.</p></div></article>
  <div class="bento-stats"><div><strong>2010</strong><span>Mulai berdiri</span></div><div><strong>{{ count($outlets) }}</strong><span>Outlet tersedia</span></div><div><strong>100%</strong><span>Halal</span></div></div>
 </div>
</section>

<section class="sec flavor-section">
 <div class="wrap">
  <div class="section-heading">
   <div class="eyebrow">Oleh-Oleh &amp; Hidangan</div><h2 class="h2">Cita Rasa Khas Langkat</h2>
   <p class="lead">Dari roti klasik hingga hampers, pilih yang paling cocok untukmu.</p>
  </div>
  <div class="flavor-grid">
   @foreach ($citaRasa as $index => $item)
    <a class="flavor-card" href="{{ route('katalog', ['kategori' => $item['title']]) }}">
     <div class="flavor-image"><img src="{{ asset($item['file']) }}" alt="{{ $item['title'] }}" loading="lazy"><span>0{{ $index + 1 }}</span></div>
     <h3>{{ $item['title'] }}</h3><p>{{ $item['text'] }}</p><b>Jelajahi →</b>
    </a>
   @endforeach
  </div>
 </div>
</section>

<section class="sec wrap home-about">
 <div class="home-about-images">
  <img class="about-image-main" src="{{ asset('images/tentang-hero.webp') }}" alt="Kue pilihan Trans Family Bakery" loading="lazy">
  <img class="about-image-small" src="{{ asset('images/tentang-pojok.webp') }}" alt="Roti Trans Family Bakery" loading="lazy">
  <span class="about-year">Sejak<br><b>2010</b></span>
 </div>
 <div class="home-about-copy">
  <div class="eyebrow">Cerita Kami</div><h2 class="h2">Dari Stabat untuk Semua</h2>
  <p class="lead">Trans Family Bakery lahir pada 8 September 2010 di Stabat dengan tekad menghadirkan roti dan kue terbaik untuk masyarakat. Dari dapur sederhana, kami tumbuh bersama pelanggan dan terus menjaga kualitas, kehalalan, serta pelayanan.</p>
  <a class="btn" href="{{ route('tentang') }}">Kenali Cerita Kami →</a>
 </div>
</section>

<section class="sec pesat-home">
 <div class="wrap pesat-home-grid">
  <div><span class="eyebrow light">Pesan · Siap · Antar</span><h2>Si PESAT, Pesan Antar</h2><p>Butuh kue tanpa perlu datang ke toko? Hubungi kami lewat WhatsApp, pilih produk, lalu tim akan membantu menyiapkan pesanan untuk area Stabat dan sekitarnya.</p>
   <ol class="pesat-quick-steps"><li><b>01</b> Hubungi kami</li><li><b>02</b> Pilih produk</li><li><b>03</b> Siap diantar</li></ol>
   <a class="btn pesat-white-button" href="{{ route('pesat') }}">Cara Pesan Si PESAT →</a>
  </div>
  <div class="pesat-home-art"><img src="{{ asset('images/produk-roti-modern.webp') }}" alt="Produk untuk pesanan Si PESAT" loading="lazy"><span>Antar<br>Stabat</span></div>
 </div>
</section>

<section class="sec wrap birthday-section">
 <div class="section-heading section-heading-row">
  <div><div class="eyebrow">Rayakan dengan Manis</div><h2 class="h2">Kue &amp; Cake Ulang Tahun</h2><p class="lead">Kue custom, dekorasi cantik, dan cita rasa premium untuk momen istimewa.</p></div>
  <a class="btn" href="{{ route('katalog', ['kategori' => 'Cake Ulang Tahun']) }}">Pesan Kue Custom →</a>
 </div>
 <div class="birthday-gallery">
  @foreach (['produk-kue-ultah.webp', 'produk-cheesecake.webp', 'produk-hampers.webp'] as $image)
   <a href="{{ route('katalog', ['kategori' => 'Cake Ulang Tahun']) }}"><img src="{{ asset('images/'.$image) }}" alt="Inspirasi kue dan cake Trans Family Bakery" loading="lazy"></a>
  @endforeach
 </div>
</section>

<section class="sec outlets-home">
 <div class="wrap">
  <div class="section-heading section-heading-row">
   <div><div class="eyebrow">Temui Kami</div><h2 class="h2">Kunjungi Outlet Terdekat</h2><p class="lead">{{ count($outlets) }} outlet di Langkat, Binjai, dan Kuala Simpang.</p></div>
   <a class="more" href="{{ route('toko') }}">Lihat semua outlet →</a>
  </div>
  <div class="home-outlet-grid">
   @foreach (array_slice($outlets, 0, 3) as $outlet)
    <article class="home-outlet-card">
     @if ($outlet['img'])<img src="{{ $outlet['img'] }}" alt="{{ $outlet['name'] }}" loading="lazy">@else<x-ph label="Foto outlet"/>@endif
     <div><span class="eyebrow">{{ $outlet['city'] }}</span><h3>{{ $outlet['name'] }}</h3><p>{{ $outlet['address'] ?: $outlet['hours'] }}</p><a class="more" href="{{ $outlet['route'] }}" target="_blank" rel="noopener">Buka peta →</a></div>
    </article>
   @endforeach
  </div>
 </div>
</section>

<section class="sec testimonial-section">
 <div class="wrap">
  <div class="section-heading"><div class="eyebrow">Kata Pelanggan</div><h2 class="h2">Cerita dari Pelanggan</h2><p class="lead">Terima kasih telah menjadi bagian dari perjalanan kami.</p></div>
  <div class="swiper testimonial-swiper" data-swiper='{"slidesPerView":1,"spaceBetween":18,"loop":true,"autoplay":6000,"breakpoints":{"760":{"slidesPerView":2},"1080":{"slidesPerView":3}}}'>
   <div class="swiper-wrapper">
    @foreach (array_slice($quotes, 0, 6) as $quote)
     <div class="swiper-slide"><article class="testimonial-card"><span class="testimonial-stars" aria-label="5 bintang">★★★★★</span><blockquote>“{{ $quote }}”</blockquote><b>Pelanggan Trans Family</b></article></div>
    @endforeach
   </div><div class="swiper-pagination"></div>
  </div>
 </div>
</section>

<section class="sec wrap popular-articles">
 <div class="section-heading section-heading-row">
  <div><div class="eyebrow">Baca &amp; Temukan</div><h2 class="h2">Artikel Populer</h2><p class="lead">Cerita dan rekomendasi dari Trans Family Bakery.</p></div>
  <a class="more" href="{{ route('artikel') }}">Semua artikel →</a>
 </div>
 @if (count($articles))
  <div class="home-article-grid">
   @foreach ($articles as $index => $article)
    <a class="home-article-card" href="{{ route('artikel.show', $article['slug']) }}">
     <span class="article-rank">#{{ $index + 1 }}</span>
     @if ($article['img'])<img src="{{ $article['img'] }}" alt="{{ $article['title'] }}" loading="lazy">@else<x-ph label="Artikel"/>@endif
     <div><span class="eyebrow">{{ $article['category'] }}</span><h3>{{ $article['title'] }}</h3><p>{{ $article['excerpt'] }}</p><b>Baca selengkapnya →</b></div>
    </a>
   @endforeach
  </div>
 @else
  <p class="empty-note">Artikel baru akan hadir di sini.</p>
 @endif
</section>

<section class="sec social-section">
 <div class="wrap social-section-grid">
  <div><div class="eyebrow">Di Balik Layar</div><h2 class="h2">Ikuti Kami</h2><p class="lead">Lihat kabar terbaru, produk, dan keseharian Trans Family Bakery di media sosial.</p>
   <div class="social-links social-links-buttons">
    <a href="{{ config('site.instagram') }}" target="_blank" rel="noopener">Instagram ↗</a><a href="{{ config('site.facebook') }}" target="_blank" rel="noopener">Facebook ↗</a><a href="{{ config('site.tiktok') }}" target="_blank" rel="noopener">TikTok ↗</a>
   </div>
  </div>
  <a class="social-preview" href="{{ config('site.instagram') }}" target="_blank" rel="noopener"><img src="{{ asset('images/kolase-1.webp') }}" alt="Kreasi Trans Family Bakery" loading="lazy"><span>@transfamilybakery <b>Lihat Instagram ↗</b></span></a>
 </div>
</section>

<section class="sec wrap">
 <div class="closing-banner">
  <div><span class="eyebrow">Siap untuk sesuatu yang manis?</span><h2>Pesan Kue Favoritmu Hari Ini</h2><p>Siap antar atau ambil di outlet.</p></div>
  <div class="closing-actions"><a class="btn" href="{{ route('pesat') }}">Pesan Sekarang</a><a class="btn ghost" href="{{ route('kontak') }}">Hubungi Kami</a></div>
 </div>
</section>
@endsection
