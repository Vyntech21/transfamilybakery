@extends('admin.layout')
@section('title', 'Artikel')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
  <h1 style="margin:0">Artikel</h1>
  <a class="btn" href="{{ route('admin.articles.create') }}">+ Artikel Baru</a>
</div>

<div class="card">
@if ($articles->isEmpty())
  <p>Belum ada artikel. Klik "Artikel Baru" untuk menambahkan.</p>
@else
<div style="overflow-x:auto">
<table>
  <thead><tr><th>Artikel</th><th>Kategori</th><th>Status</th><th></th></tr></thead>
  <tbody>
  @foreach ($articles as $article)
    <tr>
      <td>
        <b>{{ $article->title }}</b>
        @if ($article->is_featured)<div class="hint">Artikel utama</div>@endif
      </td>
      <td>{{ $article->category?->name ?? 'Umum' }}</td>
      <td>
        @if (! $article->published_at)
          <span class="pill nonaktif">Draf</span>
        @elseif ($article->published_at->isFuture())
          <span class="pill terjadwal">Terjadwal</span>
        @else
          <span class="pill tayang">Tayang</span>
        @endif
      </td>
      <td>
        <div class="actions">
          <a class="btn ghost" href="{{ route('admin.articles.edit', $article) }}">Ubah</a>
          <form class="inline" method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                onsubmit="return confirm('Hapus artikel ini?')">
            @csrf @method('DELETE')
            <button class="btn red">Hapus</button>
          </form>
        </div>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
</div>
{{ $articles->links() }}
@endif
</div>
@endsection
