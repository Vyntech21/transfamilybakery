@extends('layouts.site')
@section('title', 'Hubungi Kami')
@section('description', 'Hubungi Trans Family Bakery Stabat melalui WhatsApp, telepon, atau kunjungi outlet pusat.')

@section('content')
<section class="page-hero contact-hero">
 <div class="wrap">
  <span class="eyebrow">Kami Siap Membantu</span>
  <h1>Hubungi Kami</h1>
  <p class="lead">Pilih cara yang paling mudah. Kami melayani setiap hari pukul {{ $hours }} WIB.</p>
 </div>
</section>

<section class="wrap contact-quick">
 <a class="contact-card contact-whatsapp" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">
  <span class="contact-icon">WA</span><span><b>WhatsApp</b><small>Pesan dan tanya produk</small></span><strong>→</strong>
 </a>
 <a class="contact-card contact-phone" href="tel:+{{ $wa }}">
  <span class="contact-icon">☎</span><span><b>Telepon</b><small>Hubungi outlet pusat</small></span><strong>→</strong>
 </a>
 <a class="contact-card contact-address" href="https://maps.google.com/?q={{ rawurlencode($address) }}" target="_blank" rel="noopener">
  <span class="contact-icon">⌖</span><span><b>Outlet Pusat</b><small>Stabat, Langkat</small></span><strong>→</strong>
 </a>
</section>

<section class="sec wrap contact-content">
 <div class="contact-form-panel">
  <span class="eyebrow">Ada yang ingin ditanyakan?</span>
  <h2 class="h2">Kirim Pesan</h2>
  <p class="muted">Form ini akan menyiapkan pesan untuk dikirim melalui WhatsApp, bukan email.</p>
  <form class="contact-form" x-data="contactForm(@js($wa))" @submit.prevent="send">
   <label for="contact-name">Nama</label>
   <input id="contact-name" type="text" x-model="name" autocomplete="name" required>
   <label for="contact-phone">Nomor WhatsApp</label>
   <input id="contact-phone" type="tel" x-model="phone" autocomplete="tel" required>
   <label for="contact-message">Pesan</label>
   <textarea id="contact-message" rows="5" x-model="message" required></textarea>
   <button class="btn" type="submit">Kirim lewat WhatsApp →</button>
  </form>
 </div>
 <div class="contact-map-panel">
  <div class="map-frame">
   <iframe title="Peta Trans Family Bakery outlet pusat Stabat" src="https://maps.google.com/maps?q=Trans%20Family%20Bakery%20Stabat&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
  <div class="address-card">
   <span class="eyebrow">Outlet Pusat</span>
   <h3>Trans Family Bakery Stabat</h3>
   <p>{{ $address }}</p>
   <a class="more" href="https://maps.google.com/?q={{ rawurlencode($address) }}" target="_blank" rel="noopener">Buka petunjuk arah →</a>
  </div>
 </div>
</section>

<section class="sec contact-details">
 <div class="wrap contact-details-grid">
  <article class="card hours-card"><span class="eyebrow">Setiap Hari</span><h2 class="h2">Jam Buka</h2><p>{{ $hours }} WIB</p><p class="muted">Jam pemesanan Si PESAT: 09.00–16.30 WIB.</p></article>
  <article class="card social-card"><span class="eyebrow">Tetap Terhubung</span><h2 class="h2">Ikuti Kami</h2>
   <div class="social-links">
    <a href="{{ config('site.instagram') }}" target="_blank" rel="noopener">Instagram <span>↗</span></a>
    <a href="{{ config('site.facebook') }}" target="_blank" rel="noopener">Facebook <span>↗</span></a>
    <a href="{{ config('site.tiktok') }}" target="_blank" rel="noopener">TikTok <span>↗</span></a>
   </div>
   <a class="btn" href="{{ route('pesat') }}">Pelajari Si PESAT →</a>
  </article>
 </div>
</section>
@endsection
