@extends('layouts.site')
@section('title', 'Artikel')
@section('description', 'Artikel dan cerita seputar roti, kue, dan oleh-oleh khas Langkat dari Trans Family Bakery.')

@section('content')
<section class="sec wrap article-list-page">
 <header class="article-list-heading">
  <div class="eyebrow">Tips dan Rekomendasi</div>
  <h1>Artikel</h1>
  <p class="lead">Cerita, inspirasi, dan tips seputar roti serta kue dari Trans Family Bakery.</p>
 </header>

 <div class="article-list">
  @forelse ($articles as $article)
   <article class="article-list-item">
    <a class="article-list-image" href="{{ route('artikel.show', $article['slug']) }}">
     @if ($article['img'])
      <img src="{{ $article['img'] }}" alt="{{ $article['title'] }}" loading="lazy">
     @else
      <span>Trans Family Bakery</span>
     @endif
    </a>
    <div class="article-list-content">
     <p class="article-list-meta">{{ $article['category'] }} · {{ $article['date'] }}</p>
     <h2><a href="{{ route('artikel.show', $article['slug']) }}">{{ $article['title'] }}</a></h2>
     <p>{{ $article['excerpt'] }}</p>
     <a class="more" href="{{ route('artikel.show', $article['slug']) }}">Baca selengkapnya →</a>
    </div>
   </article>
  @empty
   <p class="empty-state">Belum ada artikel yang dipublikasikan.</p>
  @endforelse
 </div>
</section>
@endsection
