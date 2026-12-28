@extends('layout')
@section('isi')
<h1>Halo, {{ auth()->user()->name }}</h1>
<div class="grid">
  <div class="kartu map">Surat masuk <span class="angka">{{ $masuk }}</span></div>
  <div class="kartu map">Surat keluar <span class="angka">{{ $keluar }}</span></div>
  <div class="kartu map">Total arsip <span class="angka">{{ $masuk + $keluar }}</span></div>
</div>
<div class="kartu map">
  <h2>Surat 6 bulan terakhir</h2>
  @php $max = max(1, $months->max('total')); @endphp
  <div class="grafik">
    @foreach ($months as $m)
      <div>{{ $m['total'] }}<i style="height:{{ $m['total'] / $max * 120 }}px"></i>{{ $m['label'] }}</div>
    @endforeach
  </div>
</div>
<div class="kartu map tabel">
  <h2>Baru diarsipkan</h2>
  <table>
    @forelse ($latest as $l)
      <tr><td><span class="cap {{ $l->type }}">{{ ucfirst($l->type) }}</span></td><td>{{ $l->number }}</td><td>{{ $l->subject }}</td><td>{{ $l->date->format('d/m/Y') }}</td></tr>
    @empty
      <tr><td>Arsip masih kosong. Mulai dari “Arsipkan surat”.</td></tr>
    @endforelse
  </table>
</div>
@endsection
