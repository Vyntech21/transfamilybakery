@if ($errors->any())
  <div class="err"><b>Periksa lagi isian Anda:</b>
    <ul style="margin:6px 0 0 18px">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
  </div>
@endif

<label for="title">Judul artikel *</label>
<input id="title" type="text" name="title" value="{{ old('title', $article->title) }}" maxlength="255" required>

<label for="article_category_id">Kategori</label>
<select id="article_category_id" name="article_category_id">
  <option value="">Tanpa kategori</option>
  @foreach ($categories as $category)
    <option value="{{ $category->id }}" @selected(old('article_category_id', $article->article_category_id) == $category->id)>
      {{ $category->name }}
    </option>
  @endforeach
</select>

<label for="excerpt">Ringkasan</label>
<textarea id="excerpt" name="excerpt" rows="3" maxlength="1000">{{ old('excerpt', $article->excerpt) }}</textarea>

<label for="body">Isi artikel</label>
<textarea id="body" name="body" rows="12">{{ old('body', $article->body) }}</textarea>
<div class="hint">Teks biasa; baris baru akan dipertahankan saat ditampilkan.</div>

<label for="image">Gambar (jpg/png/webp, maks 5 MB)</label>
<input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp">
@if ($article->image_url)
  <p class="hint">Gambar sekarang:</p>
  <img src="{{ $article->image_url }}" alt="" style="max-width:180px;border-radius:6px;margin-top:4px">
  <label class="check"><input type="checkbox" name="remove_image" value="1"> Hapus gambar</label>
@endif

<div class="row2">
  <div>
    <label for="read_minutes">Waktu baca (menit)</label>
    <input id="read_minutes" type="number" name="read_minutes" min="1" max="120" value="{{ old('read_minutes', $article->read_minutes) }}">
  </div>
  <div>
    <label for="published_at">Jadwalkan publikasi</label>
    <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}">
    <input type="hidden" name="publish_now" value="0">
    <label class="check"><input id="publish_now" type="checkbox" name="publish_now" value="1" @checked(old('publish_now', ! $article->exists))> Terbitkan sekarang</label>
    <div class="hint">Dicentang secara bawaan untuk artikel baru. Hapus centang dan isi waktu mendatang untuk menjadwalkan, atau kosongkan waktunya untuk menyimpan sebagai draf.</div>
  </div>
</div>

<input type="hidden" name="is_featured" value="0">
<label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured))> Tampilkan sebagai artikel utama</label>
