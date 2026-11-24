@extends('admin.layout')
@section('title', 'Ubah Artikel')

@section('content')
<h1>Ubah Artikel</h1>
<form class="card" method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  @include('admin.articles.form')
  <div class="actions" style="margin-top:20px">
    <button class="btn">Simpan Perubahan</button>
    <a class="btn ghost" href="{{ route('admin.articles.index') }}">Batal</a>
  </div>
</form>
@endsection
