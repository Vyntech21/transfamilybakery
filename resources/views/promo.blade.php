@extends('layouts.site')
@section('title', 'Promo Terbaru')
@section('description', 'Lihat promo aktif Trans Family Bakery dan pesan langsung melalui WhatsApp.')

@section('content')
<section class="promo-page-hero">
 <div class="wrap promo-page-hero-inner">
  <div>
   <span class="eyebrow light">Penawaran Spesial</span>
   <h1>Promo untuk Momen yang Lebih Manis</h1>
   <p class="lead light">Temukan penawaran yang sedang berlangsung. Detail dan syarat mengikuti informasi di setiap promo.</p>
   <a class="btn promo-hero-button" href="{{ route('katalog') }}">Lihat Katalog →</a>
  </div>
  <div class="promo-hero-mark" aria-hidden="true"><span>HEMAT</span><strong>!</strong></div>
 </div>
</section>

<section class="sec wrap">
 <div class="section-heading">
  <div class="eyebrow">Jangan Lewatkan</div>
  <h2 class="h2">Promo yang Sedang Berlangsung</h2>
  <p class="lead">Periksa masa berlaku dan informasi promo sebelum memesan.</p>
 </div>
 @if ($promos->isNotEmpty())
  <div class="promo-grid promo-page-grid">
   @foreach ($promos as $index => $promo)
    <article class="promo-card">
     @if ($promo->image_url || $promo->video_url)
      <div class="promo-media">
       @if ($promo->image_url)<img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" loading="lazy">@endif
       @if ($promo->video_url)
        <video controls playsinline preload="metadata" aria-label="Video promo {{ $promo->title }}">
         <source src="{{ $promo->video_url }}">
         Browser Anda tidak mendukung pemutar video.
        </video>
       @endif
      </div>
     @endif
     <div class="promo-body">
      <div class="promo-index">PROMO {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</div>
      @if ($promo->badge)<span class="promo-badge">{{ $promo->badge }}</span>@endif
      <h3>{{ $promo->title }}</h3>
      @if ($promo->discount_label)<div class="promo-label">{{ $promo->discount_label }}</div>@endif
      @if ($promo->description)<p>{{ $promo->description }}</p>@endif
      @if ($promo->starts_at)<p class="promo-until">Mulai {{ $promo->starts_at->translatedFormat('d F Y') }}</p>@endif
      @if ($promo->ends_at)<p class="promo-until">Berakhir {{ $promo->ends_at->translatedFormat('d F Y') }}</p>@endif
      <a class="btn" href="{{ $promo->cta_link }}" @if (! $promo->cta_url) target="_blank" rel="noopener" @endif>Klaim via WhatsApp →</a>
     </div>
    </article>
   @endforeach
  </div>
 @else
  <div class="empty-state">
   <span class="empty-state-icon">%</span>
   <h3>Belum ada promo aktif</h3>
   <p>Silakan cek kembali nanti atau lihat produk favorit kami di katalog.</p>
   <a class="btn" href="{{ route('katalog') }}">Jelajahi Katalog →</a>
  </div>
 @endif
</section>

<section class="sec promo-ended">
 <div class="wrap">
  <div class="section-heading">
   <div class="eyebrow">Arsip</div>
   <h2 class="h2">Promo yang Telah Berakhir</h2>
  </div>
  @if ($endedPromos->isNotEmpty())
   <div class="ended-promo-list">
    @foreach ($endedPromos as $promo)
     <article class="ended-promo">
      <span class="ended-label">Berakhir</span>
      <div><h3>{{ $promo->title }}</h3>@if ($promo->ends_at)<p>{{ $promo->ends_at->translatedFormat('d F Y') }}</p>@endif</div>
     </article>
    @endforeach
   </div>
  @else
   <p class="muted">Belum ada promo yang berakhir.</p>
  @endif
 </div>
</section>

<section class="sec wrap">
 <div class="closing-banner">
  <div><span class="eyebrow">Trans Family Bakery</span><h2>Pesan Kue Favoritmu Hari Ini</h2><p>Siap antar atau ambil di outlet.</p></div>
  <div class="closing-actions"><a class="btn" href="{{ route('pesat') }}">Pesan via Si PESAT</a><a class="btn ghost" href="{{ route('katalog') }}">Lihat Katalog</a></div>
 </div>
</section>
@endsection
