@extends('layouts.site')
@section('title', 'Katalog Produk')
@section('description', 'Temukan roti, kue, cheesecake, pastry, dan hampers Trans Family Bakery. Pesan langsung via WhatsApp.')

@section('content')
<section class="catalog-page" x-data="catalog(@js($items), @js($cats), @js($wa))" @click.outside="focus = false" @keydown.escape.window="selected = null">
 <div class="catalog-intro">
  <div class="wrap">
   <span class="eyebrow">Dibuat Fresh Setiap Hari</span>
   <h1>Nikmati Produk Kami</h1>
   <p class="lead">Cari roti dan kue favoritmu untuk dinikmati atau dibagikan.</p>
   <div class="catalog-search-main"><label for="catalog-search" class="sr-only">Cari produk</label><input id="catalog-search" type="search" x-model="q" @focus="focus = true" placeholder="Cari roti, kue, atau hampers..." autocomplete="off"><span aria-hidden="true">⌕</span></div>
  </div>
 </div>

 <div class="wrap catalog-content">
  <div class="catalog-filter-bar" @focusin="focus = true">
   <div class="catalog-filter-heading"><div><span class="eyebrow">Temukan Pilihanmu</span><h2>Filter dan Urutkan</h2></div><span class="catalog-result-count"><b x-text="filtered.length"></b> produk</span></div>
   <div class="catalog-filter-controls">
    <div class="chips catalog-chips">
     <button type="button" class="chip" :class="{ on: cat === 'Semua' }" @click="pickCategory('Semua')">Semua</button>
     <template x-for="c in cats" :key="c"><button type="button" class="chip" :class="{ on: cat === c }" @click="pickCategory(c)" x-text="c"></button></template>
    </div>
    <label class="catalog-sort">Urutkan
     <select x-model="sort" aria-label="Urutkan produk"><option value="popular">Terlaris</option><option value="name">Nama A–Z</option></select>
    </label>
   </div>
   <ul class="suggest" x-show="focus && suggestions.length" x-transition>
    <li class="suggest-title">Pilihan untukmu</li>
    <template x-for="i in suggestions" :key="i.slug"><li><button type="button" @click="selected = i; focus = false"><b x-text="i.name"></b><em x-show="i.badge" x-text="i.badge"></em></button></li></template>
   </ul>
  </div>

  <div class="catalog-products-heading"><h2>Daftar Produk</h2><a class="more" href="{{ route('pesat') }}">Pesan lewat Si PESAT →</a></div>
  <div class="grid4 cards-eq catalog-product-grid">
   <template x-for="i in visible" :key="i.slug">
    <article class="card pcard catalog-product-card" role="button" tabindex="0" :aria-label="'Lihat detail ' + i.name" @click="selected = i" @keydown.enter="selected = i" @keydown.space.prevent="selected = i">
     <div class="ph pimg"><template x-if="i.img"><img :src="i.img" :alt="i.name" loading="lazy"></template><span x-text="i.name"></span><em class="badge" x-show="i.badge" x-text="i.badge"></em></div>
     <span class="product-category" x-text="i.category || 'Pilihan Trans Family'"></span>
     <h3 x-text="i.name"></h3>
     <p class="price" x-text="rupiah(i.price)"></p>
     <span class="btn block" aria-hidden="true">Lihat detail →</span>
    </article>
   </template>
  </div>
  <p class="empty-note" x-show="!filtered.length">Produk tidak ditemukan. Coba kata lain atau pilih kategori “Semua”.</p>
  <div class="tc catalog-load-more" x-show="hasMore"><button type="button" class="btn ghost" @click="loadMore()">Muat 12 Produk Lagi</button></div>

  <div class="catalog-bottom-cta"><div><span class="eyebrow">Butuh bantuan memilih?</span><h2>Tanyakan Produk Favoritmu</h2></div><a class="btn" href="{{ route('pesat') }}">Hubungi Si PESAT →</a></div>
 </div>

 <div class="product-modal" x-show="selected" x-cloak x-transition.opacity @click.self="selected = null">
  <section class="product-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="product-modal-title">
   <button class="modal-close" type="button" @click="selected = null" aria-label="Tutup detail produk">×</button>
   <template x-if="selected">
    <div class="product-modal-content">
     <div class="product-modal-image"><template x-if="selected.img"><img :src="selected.img" :alt="selected.name"></template><span x-show="!selected.img" x-text="selected.name"></span></div>
     <div class="product-modal-info"><span class="eyebrow" x-text="selected.category || 'Trans Family Bakery'"></span><h2 id="product-modal-title" x-text="selected.name"></h2><span class="product-modal-badge" x-show="selected.badge" x-text="selected.badge"></span><p>Produk pilihan Trans Family Bakery. Tanyakan detail ukuran dan ketersediaan kepada tim kami.</p><strong class="product-modal-price" x-text="rupiah(selected.price)"></strong><a class="btn" :href="wa(selected)" target="_blank" rel="noopener">Pesan via WhatsApp →</a></div>
    </div>
   </template>
  </section>
 </div>
</section>
@endsection
