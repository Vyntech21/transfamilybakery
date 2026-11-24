@use('App\Support\Wa')
@extends('layouts.site')
@section('title', 'Si PESAT – Pesan Kue Tanpa ke Toko')
@section('description', 'Pesan kue Trans Family Bakery lewat WhatsApp. Si PESAT melayani Stabat dan sekitarnya.')

@section('content')
<section class="pesat-hero">
 <div class="wrap pesat-hero-grid">
  <div class="pesat-hero-copy">
   <span class="eyebrow light">Pesan · Siap · Antar</span>
   <h1>Si PESAT</h1>
   <p class="pesat-hero-lead">Pesan kue tanpa perlu ke toko.</p>
   <p>Hubungi kami lewat WhatsApp, pilih produk favorit, dan tim kami akan membantu menyiapkan pesanan untuk area Stabat dan sekitarnya.</p>
   <a class="btn pesat-hero-button" href="{{ Wa::link('Halo kak, saya mau pesan lewat Si PESAT.') }}" target="_blank" rel="noopener">Pesan Sekarang via WhatsApp →</a>
   <div class="pesat-hero-badges"><span>⌖ Antar Stabat</span><span>◷ Pesan 09.00–16.30 WIB</span></div>
  </div>
  <div class="pesat-phone-wrap" aria-label="Contoh tampilan pemesanan Si PESAT">
   <div class="pesat-phone"><div class="phone-speaker"></div><span class="phone-status">Trans Family Bakery</span><img src="{{ asset('images/produk-kue-ultah.webp') }}" alt="Kue yang dapat dipesan melalui Si PESAT"><div class="phone-order"><b>Pesanan manis siap!</b><span>Hubungi kami untuk mulai memesan.</span><span class="phone-order-button">Tanya via WhatsApp</span></div></div>
   <span class="pesat-delivery-stamp">SIAP<br>DIANTAR</span>
  </div>
 </div>
</section>

<section class="sec wrap">
 <div class="section-heading">
  <div class="eyebrow">Layanan Trans Family</div><h2 class="h2">Pilih yang Kamu Butuhkan</h2>
  <p class="lead">Satu tempat untuk pesanan cepat, kue custom, dan hadiah spesial.</p>
 </div>
 <div class="service-cards">
  <article class="service-card service-featured"><span class="service-icon">↗</span><span class="eyebrow">Pesan · Siap · Antar</span><h3>Si PESAT</h3><p>Pesan roti dan kue melalui WhatsApp, tanpa harus datang ke toko.</p><a class="more" href="#cara-pesan">Cara pesan →</a></article>
  <article class="service-card"><span class="service-icon service-icon-yellow">✦</span><span class="eyebrow">Untuk Perayaan</span><h3>Kue Ulang Tahun Custom</h3><p>Pilih kue untuk merayakan momen istimewa bersama orang tersayang.</p><a class="more" href="{{ route('katalog', ['kategori' => 'Cake Ulang Tahun']) }}">Lihat katalog →</a></article>
  <article class="service-card"><span class="service-icon service-icon-red">♡</span><span class="eyebrow">Untuk Dibagikan</span><h3>Hampers &amp; Oleh-Oleh</h3><p>Bawa rasa khas Langkat sebagai hadiah atau bekal perjalanan.</p><a class="more" href="{{ route('katalog', ['kategori' => 'Oleh-Oleh & Hampers']) }}">Lihat katalog →</a></article>
 </div>
</section>

<section class="sec pesat-steps-section" id="cara-pesan">
 <div class="wrap">
  <div class="section-heading"><div class="eyebrow">Mudah dan Praktis</div><h2 class="h2">Cara Pesan</h2><p class="lead">Empat langkah mudah untuk memulai pesanan.</p></div>
  <ol class="pesat-steps">
   <li><span>01</span><div><h3>Hubungi Kami</h3><p>Mulai percakapan melalui WhatsApp.</p></div></li>
   <li><span>02</span><div><h3>Pilih Produk</h3><p>Sampaikan produk dan jumlah yang diinginkan.</p></div></li>
   <li><span>03</span><div><h3>Konfirmasi Pesanan</h3><p>Tim kami membantu mengecek detail pesanan.</p></div></li>
   <li><span>04</span><div><h3>Siap Diantar</h3><p>Pesanan disiapkan untuk area layanan.</p></div></li>
  </ol>
 </div>
</section>

<section class="sec wrap pesat-area">
 <div class="pesat-area-info">
  <div class="eyebrow">Kapan dan di Mana</div><h2 class="h2">Area &amp; Jam Operasional</h2>
  <p class="lead left">Tanyakan ketersediaan pengantaran untuk alamat Anda kepada admin kami.</p>
  <div class="area-info-cards"><article><span>⌖</span><div><small>Area Layanan</small><b>{{ $area }}</b></div></article><article><span>◷</span><div><small>Jam Pemesanan</small><b>{{ $hours }} WIB</b></div></article></div>
  <a class="btn" href="{{ Wa::link('Halo kak, apakah Si PESAT melayani alamat saya?') }}" target="_blank" rel="noopener">Tanyakan Area Antar →</a>
 </div>
 <div class="pesat-map-frame"><iframe title="Peta area layanan Si PESAT di Stabat" src="https://maps.google.com/maps?q=Stabat%20Langkat&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe><span class="map-area-label">Stabat &amp; sekitarnya</span></div>
</section>

<section class="sec best-seller-section">
 <div class="wrap">
  <div class="section-heading section-heading-row"><div><div class="eyebrow">Pilihan Favorit</div><h2 class="h2">Produk Best Seller</h2><p class="lead">Tanyakan ketersediaan dan harga terbaru saat memesan.</p></div><a class="more" href="{{ route('katalog') }}">Lihat katalog →</a></div>
  @if ($layout === 'grid')
   <div class="grid4 cards-eq">@foreach (array_slice($best, 0, 4) as $p)@include('partials.best-card', ['p' => $p])@endforeach</div>
  @else
   <div class="swiper sw" data-swiper='{"slidesPerView":1.4,"spaceBetween":16,"grabCursor":true,"breakpoints":{"640":{"slidesPerView":2.4},"1024":{"slidesPerView":4}}}'>
    <div class="swiper-wrapper">@foreach (array_slice($best, 0, 8) as $p)<div class="swiper-slide">@include('partials.best-card', ['p' => $p])</div>@endforeach</div>
    <button class="swiper-button-prev" aria-label="Produk sebelumnya"></button><button class="swiper-button-next" aria-label="Produk berikutnya"></button><div class="swiper-pagination"></div>
   </div>
  @endif
 </div>
</section>

<section class="sec faq-section" x-data="{ openFaq: 0 }">
 <div class="wrap faq-wrap">
  <div class="section-heading"><div class="eyebrow">Jawaban Cepat</div><h2 class="h2">Pertanyaan Umum</h2></div>
  <div class="faq-list">
   <article><button type="button" @click="openFaq = openFaq === 1 ? 0 : 1" :aria-expanded="openFaq === 1">Area mana saja yang dilayani? <span x-text="openFaq === 1 ? '−' : '+'"></span></button><div x-show="openFaq === 1"><p>Si PESAT melayani {{ $area }}. Hubungi admin untuk memastikan alamat pengantaran Anda.</p></div></article>
   <article><button type="button" @click="openFaq = openFaq === 2 ? 0 : 2" :aria-expanded="openFaq === 2">Kapan saya bisa memesan? <span x-text="openFaq === 2 ? '−' : '+'"></span></button><div x-show="openFaq === 2"><p>Jam pemesanan Si PESAT adalah {{ $hours }} WIB.</p></div></article>
   <article><button type="button" @click="openFaq = openFaq === 3 ? 0 : 3" :aria-expanded="openFaq === 3">Bagaimana cara pembayaran? <span x-text="openFaq === 3 ? '−' : '+'"></span></button><div x-show="openFaq === 3"><p>Admin akan menginformasikan metode pembayaran dan konfirmasi pesanan melalui WhatsApp.</p></div></article>
   <article><button type="button" @click="openFaq = openFaq === 4 ? 0 : 4" :aria-expanded="openFaq === 4">Apakah bisa memesan mendadak? <span x-text="openFaq === 4 ? '−' : '+'"></span></button><div x-show="openFaq === 4"><p>Tanyakan ketersediaan produk dan waktu persiapan kepada admin. Pesanan mengikuti stok serta kapasitas saat itu.</p></div></article>
  </div>
 </div>
</section>

<section class="sec wrap"><div class="closing-banner"><div><span class="eyebrow">Siap memesan?</span><h2>Pesan Kue Favoritmu Hari Ini</h2><p>Hubungi tim kami dan tanyakan ketersediaan.</p></div><div class="closing-actions"><a class="btn" href="{{ Wa::link('Halo kak, saya mau pesan lewat Si PESAT.') }}" target="_blank" rel="noopener">Pesan via WhatsApp</a><a class="btn ghost" href="{{ route('katalog') }}">Lihat Katalog</a></div></div></section>
@endsection
