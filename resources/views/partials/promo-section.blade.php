<section class="promo-sec" id="promo">
 <div class="promo-wrap">
  <div class="promo-section-heading">
   <div><span class="eyebrow light">Penawaran Terbaru</span><h2>Promo Spesial Untuk Anda</h2></div>
   <a class="promo-all-link" href="{{ route('promo') }}">Lihat Semua Promo →</a>
  </div>
  @if ($promos->isNotEmpty())
   <div class="promo-grid">
    @foreach ($promos as $p)
     <article class="promo-card">
      @if ($p->image_url || $p->video_url)
       <div class="promo-media">
        @if ($p->image_url)<img src="{{ $p->image_url }}" alt="{{ $p->title }}" loading="lazy">@endif
        @if ($p->video_url)
         <video controls playsinline preload="metadata" aria-label="Video promo {{ $p->title }}">
          <source src="{{ $p->video_url }}">
          Browser Anda tidak mendukung pemutar video.
         </video>
        @endif
       </div>
      @endif
      <div class="promo-body">
       @if ($p->badge)<span class="promo-badge">{{ $p->badge }}</span>@endif
       <h3>{{ $p->title }}</h3>
       @if ($p->discount_label)<div class="promo-label">{{ $p->discount_label }}</div>@endif
       @if ($p->description)<p>{{ $p->description }}</p>@endif
       @if ($p->ends_at)<div class="promo-until">Sampai {{ $p->ends_at->translatedFormat('d F Y') }}</div>@endif
       <a class="btn" href="{{ $p->cta_link }}" @if (! $p->cta_url) target="_blank" rel="noopener" @endif>Pesan Promo →</a>
      </div>
     </article>
    @endforeach
   </div>
  @else
   <div class="promo-empty"><span>%</span><div><h3>Belum ada promo saat ini</h3><p>Ikuti kami untuk mengetahui penawaran berikutnya.</p></div><a class="btn promo-empty-button" href="{{ route('kontak') }}">Hubungi Kami</a></div>
  @endif
 </div>
</section>
