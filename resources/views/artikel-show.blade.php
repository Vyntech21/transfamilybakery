@extends('layouts.site')
@section('title', $a['title'])
@section('description', $a['excerpt'])

@section('content')
<article class="article-detail-page">
 <header class="article-detail-hero">
  <div class="wrap article-detail-hero-inner">
   <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Beranda</a><span>›</span><a href="{{ route('artikel') }}">Artikel</a><span>›</span><span>{{ $a['category'] }}</span></nav>
   <span class="article-category-pill">{{ $a['category'] }}</span>
   <h1>{{ $a['title'] }}</h1>
   <p>{{ $a['date'] }} @if ($a['read']) · {{ $a['read'] }} @endif</p>
   @if ($a['img'])<img class="article-cover" src="{{ $a['img'] }}" alt="{{ $a['title'] }}">@endif
  </div>
 </header>
 <div class="wrap article-detail-layout">
  <div class="article-content">
   @if ($a['excerpt'])<p class="article-lead">{{ $a['excerpt'] }}</p>@endif
   @if ($a['body'])<div class="article-body">{!! nl2br(e($a['body'])) !!}</div>@endif
   <a class="more" href="{{ route('artikel') }}">← Kembali ke artikel</a>
  </div>
  <aside class="article-sidebar">
   <div class="article-sidebar-card"><span class="eyebrow">Jelajahi Produk</span><h2>Temukan rasa favoritmu</h2><p>Lihat pilihan roti dan kue Trans Family Bakery.</p><a class="btn" href="{{ route('katalog') }}">Buka Katalog →</a></div>
   <div class="article-sidebar-links"><span class="eyebrow">Bagikan</span><a href="https://wa.me/?text={{ rawurlencode($a['title'].' '.url()->current()) }}" target="_blank" rel="noopener">Kirim lewat WhatsApp ↗</a></div>
  </aside>
 </div>
</article>

@if ($relatedArticles->isNotEmpty())
<section class="sec related-articles">
 <div class="wrap">
  <div class="section-heading"><span class="eyebrow">Lanjutkan Membaca</span><h2 class="h2">Baca Juga</h2></div>
  <div class="grid3 cards-eq">
   @foreach ($relatedArticles as $article)
    <a class="card acard" href="{{ route('artikel.show', $article['slug']) }}">
     <div class="ph">@if ($article['img'])<img src="{{ $article['img'] }}" alt="{{ $article['title'] }}" loading="lazy">@else<span>Artikel</span>@endif</div>
     <div class="abody"><small>{{ $article['category'] }}</small><h3>{{ $article['title'] }}</h3><p>{{ $article['excerpt'] }}</p><span class="more">Baca selengkapnya →</span></div>
    </a>
   @endforeach
  </div>
 </div>
</section>
@endif

<section class="sec wrap"><div class="closing-banner"><div><span class="eyebrow">Sudah menemukan pilihanmu?</span><h2>Pesan Kue Favoritmu</h2><p>Siap antar atau ambil di outlet.</p></div><div class="closing-actions"><a class="btn" href="{{ route('pesat') }}">Pesan via Si PESAT</a><a class="btn ghost" href="{{ route('katalog') }}">Lihat Katalog</a></div></div></section>
@endsection
