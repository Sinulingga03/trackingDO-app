@extends('layouts.app')
@section('title', 'Import CSV')
@section('content')
  <h2>Import / update data dari CSV</h2>
  <div class="formbox">
    @if ($errors->any())
      <div class="alert err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <p style="margin-top:0">Data yang sudah ada <b>tidak dihapus</b>. Baris baru ditambahkan, baris yang sudah ada diperbarui.</p>
    <ul>
      <li>Baris dianggap sama kalau <b>{{ implode(' + ', $key) }}</b> sama.</li>
      <li>Sel yang kosong di CSV <b>tidak</b> menimpa isian yang sudah ada.</li>
      <li>Tanggal TTD, tanggal berkas ke finance, dan data invoice <b>tidak disentuh</b>.</li>
      <li>Urutan kolom harus A sampai O seperti file Excel awal, dan dua baris pertama (judul + header) dilewati.</li>
    </ul>

    <form method="post" action="{{ route('import.preview') }}" enctype="multipart/form-data">
      @csrf
      <div class="grid">
        <div class="full"><label>File CSV (UTF-8)</label><input type="file" name="file" accept=".csv,.txt" required></div>
      </div>
      <div style="margin-top:18px;display:flex;gap:8px">
        <button type="submit" class="btn">Lihat pratinjau</button>
        <a class="btn light" href="{{ route('tracking') }}">Batal</a>
      </div>
    </form>
  </div>
@endsection
