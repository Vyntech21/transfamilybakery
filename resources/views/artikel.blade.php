@extends('layouts.site')
@section('title', 'Artikel')
@section('description', 'Artikel dan cerita seputar roti, kue, dan oleh-oleh khas Langkat dari Trans Family Bakery.')

@section('content')
<section class="sec wrap" x-data="articlesPage(@js($articles), @js($cats))">
 <div class="article-heading tc">
  <div class="eyebrow">Tips dan Rekomendasi</div>
  <h1 class="h2">Artikel</h1>
  <p class="lead">Temukan cerita, inspirasi, dan pilihan produk Trans Family Bakery.</p>
 </div>

 <label class="article-search"><span class="sr-only">Cari artikel</span><input type="search" x-model="q" placeholder="Cari artikel..."><span aria-hidden="true">⌕</span></label>
 <div class="chips">
  <button type="button" class="chip" :class="{ on: cat === 'Semua' }" @click="pick('Semua')">Semua</button>
  <template x-for="c in cats" :key="c"><button type="button" class="chip" :class="{ on: cat === c }" @click="pick(c)" x-text="c"></button></template>
 </div>

 <div class="popular-article-section" x-show="popular.length">
  <div class="article-section-heading"><div><span class="eyebrow">Paling Banyak Dibaca</span><h2>Artikel Populer</h2></div><span class="article-note">Pilihan untuk dibaca</span></div>
  <div class="popular-article-layout">
   <template x-if="featured">
    <a class="featured" :href="url(featured)">
     <span class="article-rank">#1</span>
     <div class="featured-image ph"><template x-if="featured.img"><img :src="featured.img" :alt="featured.title" loading="lazy"></template><span>Artikel</span></div>
     <div class="fbody"><small><b x-text="featured.category"></b> · <span x-text="featured.date"></span></small><h3 x-text="featured.title"></h3><p x-text="featured.excerpt"></p><span class="more">Baca selengkapnya →</span></div>
    </a>
   </template>
   <div class="secondary-popular">
    <template x-for="(a, index) in secondaryPopular" :key="a.slug">
     <a class="secondary-article-card" :href="url(a)">
      <span class="article-rank" x-text="'#' + (index + 2)"></span>
      <div class="secondary-article-image ph"><template x-if="a.img"><img :src="a.img" :alt="a.title" loading="lazy"></template><span>Artikel</span></div>
      <div><small x-text="a.category"></small><h3 x-text="a.title"></h3><span class="more">Baca →</span></div>
     </a>
    </template>
   </div>
  </div>
 </div>

 <p class="empty-state" x-show="!pool.length"><span x-show="!articles.length">Belum ada artikel yang dipublikasikan.</span><span x-show="articles.length">Tidak ada artikel yang sesuai. Coba kata pencarian lain atau pilih kategori “Semua”.</span></p>
 <div class="article-section-heading all-articles-heading" x-show="rest.length"><div><span class="eyebrow">Terbaru Lebih Dulu</span><h2>Semua Artikel</h2></div><span class="article-note"><b x-text="pool.length"></b> artikel</span></div>
 <div class="grid3 cards-eq article-grid">
  <template x-for="a in visible" :key="a.slug">
   <a class="card acard" :href="url(a)">
    <div class="ph"><template x-if="a.img"><img :src="a.img" :alt="a.title" loading="lazy"></template><span>Artikel</span></div>
    <div class="abody">
     <small><b x-text="a.category"></b> · <span x-text="a.date"></span></small>
     <h3 class="clamp2" x-text="a.title"></h3>
     <p class="clamp4" x-text="a.excerpt"></p>
     <span class="more">Baca selengkapnya →</span>
    </div>
   </a>
  </template>
 </div>

 <div class="tc article-load-more" x-show="hasMore"><button type="button" class="btn ghost" @click="more()">Muat artikel lainnya</button></div>
</section>
@endsection
