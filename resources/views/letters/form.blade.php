@extends('layout')
@section('isi')
<div class="kartu map sempit">
  <h2>{{ $letter->exists ? 'Ubah surat' : 'Arsipkan surat' }}</h2>
  <form method="post" enctype="multipart/form-data" action="{{ $letter->exists ? route('letters.update', $letter) : route('letters.store') }}">
    @csrf
    @if ($letter->exists) @method('PUT') @endif
    <label>Jenis
      <select name="type">
        @foreach (['masuk', 'keluar'] as $t)<option value="{{ $t }}" @selected(old('type', $letter->type) === $t)>{{ ucfirst($t) }}</option>@endforeach
      </select>
    </label>
    <label>Nomor surat <input name="number" value="{{ old('number', $letter->number) }}" required></label>
    <label>Tanggal <input type="date" name="date" value="{{ old('date', $letter->date?->format('Y-m-d')) }}" required></label>
    <label>Perihal <input name="subject" value="{{ old('subject', $letter->subject) }}" required></label>
    <label>Pengirim/Penerima <input name="party" value="{{ old('party', $letter->party) }}" required></label>
    <label>Kategori
      <select name="category">
        @foreach (['Undangan', 'Permohonan', 'Pemberitahuan', 'Keputusan', 'Lainnya'] as $c)<option @selected(old('category', $letter->category) === $c)>{{ $c }}</option>@endforeach
      </select>
    </label>
    <label>File (PDF, gambar, Word; maks. 2 MB) <input type="file" name="file"></label>
    <button>Simpan surat</button> <a href="{{ route('letters.index') }}">Batal</a>
  </form>
</div>
@endsection
