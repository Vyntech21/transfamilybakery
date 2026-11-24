@extends('layouts.site')
@section('title', 'Outlet Kami')
@section('description', 'Temukan outlet Trans Family Bakery di Langkat, Binjai, dan Kuala Simpang.')

@section('content')
<div x-data="outletsPage(@js($outlets))">
 <section class="outlet-hero">
  <div class="wrap outlet-hero-inner">
   <span class="eyebrow">Dekat denganmu</span><h1>Kunjungi Outlet Terdekat</h1>
   <p class="lead">Temukan Trans Family Bakery di Langkat, Binjai, dan Kuala Simpang.</p>
   <div class="outlet-quick-stats"><b>{{ count($outlets) }} outlet</b><span>Jam buka mengikuti informasi masing-masing outlet</span></div>
  </div>
 </section>

 <section class="sec wrap">
  <div class="outlet-filters">
   <div class="chips">
    <button type="button" class="chip" :class="{ on: city === 'Semua' }" @click="selectCity('Semua')">Semua</button>
    <template x-for="c in cities.slice(1)" :key="c"><button type="button" class="chip" :class="{ on: city === c }" @click="selectCity(c)" x-text="c"></button></template>
   </div>
   <label class="outlet-search"><span class="sr-only">Cari outlet atau kota</span><input type="search" x-model="q" @input="shown = 6; syncSelection()" placeholder="Cari outlet atau kota..."><span aria-hidden="true">⌕</span></label>
  </div>

  <div class="outlet-browser">
   <div class="outlet-results">
    <div class="outlet-results-heading"><h2>Daftar Outlet</h2><span><b x-text="matches.length"></b> lokasi</span></div>
    <div class="outlet-selector-list">
     <template x-for="o in filtered" :key="o.slug">
      <button type="button" class="outlet-selector" :class="{ selected: selected && selected.slug === o.slug }" @click="selectOutlet(o)">
       <template x-if="o.img"><img :src="o.img" :alt="o.name" loading="lazy"></template><span class="outlet-thumb" x-show="!o.img">TF</span>
       <span class="outlet-selector-text"><b x-text="o.name"></b><small x-text="o.city + ' · ' + o.hours"></small></span><span class="outlet-selector-arrow">→</span>
      </button>
     </template>
    </div>
    <p class="empty-note" x-show="!matches.length">Outlet tidak ditemukan.</p>
    <button class="btn ghost outlet-load-more" type="button" x-show="hasMore" @click="loadMore()">Muat outlet lainnya</button>
   </div>

   <aside class="outlet-map-panel">
    <div class="outlet-map-frame"><iframe title="Peta lokasi outlet Trans Family Bakery" :src="mapEmbedUrl" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe><span class="map-pin" aria-hidden="true">⌖</span></div>
    <template x-if="selected">
     <div class="outlet-selected-card">
      <span class="eyebrow" x-text="selected.city"></span><h3 x-text="selected.name"></h3>
      <p x-text="selected.address || 'Alamat lengkap dapat ditanyakan melalui WhatsApp.'"></p>
      <p class="outlet-hours">Buka: <span x-text="selected.hours"></span></p>
      <div class="outlet-actions"><a class="btn" :href="selected.route" target="_blank" rel="noopener">Arah ke Outlet →</a><a class="btn ghost" :href="selected.wa" target="_blank" rel="noopener">Telepon / WhatsApp</a></div>
     </div>
    </template>
   </aside>
  </div>
 </section>

 <section class="sec outlet-cta-section"><div class="wrap"><div class="closing-banner"><div><span class="eyebrow">Tidak sempat ke outlet?</span><h2>Pesan Antar Saja</h2><p>Tanyakan layanan Si PESAT untuk area Stabat dan sekitarnya.</p></div><div class="closing-actions"><a class="btn" href="{{ route('pesat') }}">Pesan via Si PESAT</a><a class="btn ghost" href="{{ route('kontak') }}">Hubungi Kami</a></div></div></div></section>
</div>
@endsection
