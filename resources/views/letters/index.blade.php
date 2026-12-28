@extends('layout')
@section('isi')
<h1>Daftar surat</h1>
<form class="kartu filter">
  <input name="q" value="{{ request('q') }}" placeholder="Cari nomor, perihal, nama">
  <select name="type">
    <option value="">Semua jenis</option>
    <option value="masuk" @selected(request('type') === 'masuk')>Masuk</option>
    <option value="keluar" @selected(request('type') === 'keluar')>Keluar</option>
  </select>
  <input type="date" name="from" value="{{ request('from') }}" aria-label="Dari tanggal">
  <input type="date" name="to" value="{{ request('to') }}" aria-label="Sampai tanggal">
  <button>Cari</button>
  <a href="{{ route('letters.export', request()->query()) }}">Unduh CSV</a>
</form>
<div class="kartu map tabel">
<table>
  <tr><th>Jenis</th><th>Nomor</th><th>Tanggal</th><th>Perihal</th><th>Pengirim/Penerima</th><th>Kategori</th><th>Aksi</th></tr>
  @forelse ($letters as $l)
  <tr>
    <td><span class="cap {{ $l->type }}">{{ ucfirst($l->type) }}</span></td>
    <td>{{ $l->number }}</td><td>{{ $l->date->format('d/m/Y') }}</td><td>{{ $l->subject }}</td><td>{{ $l->party }}</td><td>{{ $l->category }}</td>
    <td>
      @if ($l->file)<a href="{{ route('letters.download', $l) }}">Unduh</a>@endif
      <a href="{{ route('letters.edit', $l) }}">Ubah</a>
      <form method="post" action="{{ route('letters.destroy', $l) }}" onsubmit="return confirm('Hapus surat ini?')">
        @csrf @method('DELETE') <button class="merah">Hapus</button>
      </form>
    </td>
  </tr>
  @empty
  <tr><td colspan="7">Tidak ada surat yang cocok.</td></tr>
  @endforelse
</table>
</div>
@endsection
