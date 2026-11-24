@extends('admin.layout')
@section('title', 'Artikel Baru')

@section('content')
<h1>Artikel Baru</h1>
<form class="card" method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
  @csrf
  @include('admin.articles.form')
  <div class="actions" style="margin-top:20px">
    <button class="btn">Simpan</button>
    <a class="btn ghost" href="{{ route('admin.articles.index') }}">Batal</a>
  </div>
</form>
@endsection
