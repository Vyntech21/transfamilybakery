@use('App\Support\SiteData')
@extends('layouts.site')
@section('title', 'Tentang Kami')
@section('description', 'Tentang Trans Family Bakery: roti dan kue halal, fresh, tanpa pengawet sejak 2010 di Langkat.')

@section('content')
{{-- HERO: cerita di kiri, foto kue berlapis di kanan --}}
<section class="t-hero">
 @foreach ([[8,16,-20,0],[13,30,35,1],[20,12,10,2],[27,40,-45,3],[34,18,60,4],[41,34,-15,5],[46,10,25,6],[24,52,-30,7],[39,56,50,8],[16,62,15,9]] as [$x, $y, $r, $d])
  <span class="seed" style="left:{{ $x }}%;top:{{ $y }}%;--r:{{ $r }}deg;animation-delay:-{{ $d }}s" aria-hidden="true"></span>
 @endforeach
 <div class="wrap t-grid">
  <div class="t-text">
   <div class="eyebrow">Sejak 2010 · Dari Stabat</div>
   <h1>Tentang Kami</h1>
   <p>Kami percaya rasa yang baik dimulai dari bahan pilihan, proses yang terjaga, dan perhatian pada setiap detail.</p>
   <a class="btn" href="#cerita">Pelajari Selanjutnya →</a>
  </div>
  <div class="t-media">
   <div class="shape t-photo">
    @if ($heroPhoto ?? null)<img src="{{ $heroPhoto }}" alt="Kue khas Trans Family Bakery" fetchpriority="high" decoding="async">@endif
   </div>
   <div class="shape t-corner" aria-hidden="true">
    @if ($cornerPhoto ?? null)<img src="{{ $cornerPhoto }}" alt="" decoding="async">@endif
   </div>
  </div>
 </div>
</section>

{{-- CERITA: galeri kue dan kisah Trans Family Bakery --}}
<section class="t-story" id="cerita">
 <div class="wrap t-story-grid">
  <div class="t-slider">
   <div class="swiper sw" data-swiper='{"slidesPerView":1,"grabCursor":true,"autoplay":5000,"speed":800}'>
    <div class="swiper-wrapper">
     @foreach ($gallery as $g)
      <div class="swiper-slide">
       @if ($g['img'])
        <a class="glightbox" href="{{ $g['img'] }}" data-gallery="tentang" data-description="❝ {{ $g['caption'] }} ❞">
         <div class="shape cut-c"><img src="{{ $g['img'] }}" alt="{{ $g['caption'] }}" loading="lazy"><span class="cap">❝ {{ $g['caption'] }} ❞</span></div>
        </a>
       @else
        <div class="shape cut-c"><span class="cap">❝ {{ $g['caption'] }} ❞</span></div>
       @endif
      </div>
     @endforeach
    </div>
    <button class="swiper-button-prev" aria-label="Sebelumnya"></button>
    <button class="swiper-button-next" aria-label="Berikutnya"></button>
    <div class="swiper-pagination"></div>
   </div>
  </div>

  <div class="t-story-text">
   <div class="eyebrow">Perjalanan Sejak 2010</div>
   <h2 class="h2">Cerita Trans Family Bakery</h2>
   <p>Trans Family Bakery lahir pada 8 September 2010 di Stabat, Kabupaten Langkat, dari tekad menghadirkan roti dan kue terbaik untuk masyarakat. Sejak awal, kami ingin menjadi bagian dari momen sederhana maupun istimewa setiap keluarga.</p>
   <p>Kami menjaga kualitas dengan bahan pilihan, proses yang memperhatikan kehalalan dan keamanan pangan, serta produk yang dibuat fresh tanpa pengawet. Kini {{ $outletCount }} outlet melayani pelanggan di Langkat, Binjai, dan Kuala Simpang.</p>
   <p>Perjalanan ini terus tumbuh bersama kepercayaan pelanggan. Kami berkomitmen merawat resep, terus berinovasi, dan memberikan pelayanan dengan sepenuh hati.</p>
   <div class="vision-mission" x-data="{ tab: 'visi' }">
    <div class="vision-tabs" role="tablist" aria-label="Visi dan misi">
     <button type="button" role="tab" :aria-selected="tab === 'visi'" :class="{ active: tab === 'visi' }" @click="tab = 'visi'">Visi</button>
     <button type="button" role="tab" :aria-selected="tab === 'misi'" :class="{ active: tab === 'misi' }" @click="tab = 'misi'">Misi</button>
    </div>
    <div class="vision-panel" x-show="tab === 'visi'" role="tabpanel">
     <span class="eyebrow">Arah Kami</span>
     <blockquote>Menyajikan roti dan kue berkualitas terbaik yang halal, fresh, dan terpercaya, serta menjadi pilihan utama oleh-oleh khas Langkat.</blockquote>
    </div>
    <div class="mission-panel" x-show="tab === 'misi'" role="tabpanel">
     <ol>
      <li>Menghadirkan produk bakery dari bahan premium, tanpa pengawet dan pemanis buatan.</li>
      <li>Menjaga kehalalan, mutu, dan keamanan pangan dengan standar sertifikasi resmi.</li>
      <li>Memberikan pelayanan yang ramah, cepat, dan penuh ketulusan kepada setiap pelanggan.</li>
      <li>Terus berinovasi menghadirkan variasi produk, dari kue tradisional hingga modern.</li>
      <li>Menjadi bagian dari setiap momen berharga pelanggan, dari sajian sehari-hari hingga perayaan istimewa.</li>
      <li>Berkontribusi dalam menciptakan lapangan kerja, khususnya bagi masyarakat di Kabupaten Langkat.</li>
     </ol>
    </div>
   </div>
  </div>
 </div>
</section>

{{-- Album polaroid --}}
<section class="sec album-sec">
 <div class="wrap tc">
  <div class="eyebrow">Galeri</div>
  <h2 class="h2">Momen Trans Family Bakery</h2>
  <div class="album">
   @foreach ($story as $i => $p)
    <figure class="polaroid p{{ $i % 4 }}">
     @if ($p['img'])
      <a class="glightbox" href="{{ $p['img'] }}" data-gallery="cerita" data-description="{{ $p['caption'] }}"><img src="{{ $p['img'] }}" alt="{{ $p['caption'] }}" loading="lazy"></a>
     @else
      <x-ph label="Foto"/>
     @endif
     <figcaption>{{ $p['caption'] }}</figcaption>
    </figure>
   @endforeach
  </div>
 </div>
</section>

{{-- Garis waktu --}}
<section class="sec wrap">
 <h2 class="h2 tc">Tonggak Perjalanan</h2>
 <ol class="timeline">
  @foreach ($timeline as $t)
   <li><span class="yr">{{ $t['year'] }}</span><div><h4>{{ $t['title'] }}</h4>@if ($t['text'])<p>{{ $t['text'] }}</p>@endif</div></li>
  @endforeach
 </ol>
</section>

{{-- Nilai --}}
<section class="sec value-section">
 <div class="wrap">
  <div class="section-heading"><div class="eyebrow">Bahan, Resep, Hati</div><h2 class="h2">Yang Kami Pegang</h2></div>
  <div class="value-cards">
   <article class="value-card value-blue"><span>01</span><h3>Bahan Premium &amp; Halal</h3><p>Bahan pilihan diolah dengan perhatian pada mutu dan kehalalan.</p></article>
   <article class="value-card value-yellow"><span>02</span><h3>Resep Asli &amp; Inovatif</h3><p>Resep klasik bertemu kreasi baru untuk beragam selera.</p></article>
   <article class="value-card value-red"><span>03</span><h3>Dibuat dengan Sepenuh Hati</h3><p>Setiap produk disiapkan dengan teliti untuk momenmu.</p></article>
  </div>
 </div>
</section>

<section class="sec wrap certification-section">
 <div class="section-heading"><div class="eyebrow">Resmi dan Terpercaya</div><h2 class="h2">Terjamin Halal dan Aman</h2></div>
 <div class="certification-strip">
  <div><b>HALAL</b><span>Produk halal</span></div><div><b>DINKES</b><span>Izin Dinkes</span></div><div><b>BPOM</b><span>Terdaftar BPOM</span></div><div><b>NO</b><span>Tanpa pengawet</span></div>
 </div>
</section>

<section class="sec team-section">
 <div class="wrap team-section-inner">
  <img src="{{ asset('images/tim-transfamily.webp') }}" alt="Tim Trans Family Bakery" loading="lazy">
  <div class="team-card"><span class="eyebrow">Orang di Balik Setiap Kue</span><h2 class="h2">Tim Kami</h2><p>Setiap produk lahir dari kerja sama, ketelitian, dan semangat melayani pelanggan.</p><div class="closing-actions"><a class="btn" href="{{ route('katalog') }}">Lihat Katalog</a><a class="btn ghost" href="{{ route('kontak') }}">Hubungi Kami</a></div></div>
 </div>
</section>
@endsection
