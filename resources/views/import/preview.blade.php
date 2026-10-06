@extends('layouts.app')
@section('title', 'Pratinjau import')
@section('content')
  <h2>Pratinjau import</h2>
  <p style="color:#6b7280">Belum ada data yang diubah. Periksa ringkasan di bawah, lalu klik <b>Terapkan</b>.</p>

  <div class="cards">
    <div class="card"><b>{{ number_format($stats['baru']) }}</b><span>Baris baru</span></div>
    <div class="card"><b>{{ number_format($stats['diperbarui']) }}</b><span>Akan diperbarui</span></div>
    <div class="card"><b>{{ number_format($stats['sama']) }}</b><span>Tidak berubah</span></div>
    <div class="card"><b>{{ number_format(count($stats['dilewati'])) }}</b><span>Dilewati (kunci kosong)</span></div>
    <div class="card"><b>{{ number_format($stats['dobel']) }}</b><span>Kunci dobel di file</span></div>
  </div>

  @if (count($stats['dilewati']))
    <div class="alert err">
      Baris ke-{{ implode(', ', array_slice($stats['dilewati'], 0, 20)) }}{{ count($stats['dilewati']) > 20 ? ', ...' : '' }}
      dilewati karena kolom {{ implode(' / ', $key) }} kosong.
    </div>
  @endif

  @if ($stats['dobel'])
    <div class="alert err">
      Ada {{ $stats['dobel'] }} baris dengan {{ implode(' + ', $key) }} yang sama di dalam file ini. Baris kedua dan seterusnya
      digabung ke baris pertama. Kalau ini tidak sengaja, perbaiki filenya dulu.
    </div>
  @endif

  @if (count($stats['contoh']))
    <div class="wrap" style="margin-bottom:16px">
      <table style="min-width:600px">
        <thead><tr><th>Jenis</th><th>PO</th><th>No</th><th>Item</th><th>Kolom berubah</th></tr></thead>
        <tbody>
        @foreach ($stats['contoh'] as $c)
          <tr>
            <td>{{ $c['jenis'] }}</td><td>{{ $c['po'] }}</td><td>{{ $c['urut'] }}</td><td>{{ $c['item'] }}</td>
            <td>{{ $c['kolom'] ? implode(', ', $c['kolom']) : '-' }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  @endif

  <div style="display:flex;gap:8px">
    @if ($stats['baru'] + $stats['diperbarui'] > 0)
      <form method="post" action="{{ route('import.apply') }}">
        @csrf
        <button type="submit" class="btn green">Terapkan</button>
      </form>
    @endif
    <a class="btn light" href="{{ route('import.index') }}">Unggah ulang</a>
    <a class="btn light" href="{{ route('tracking') }}">Batal</a>
  </div>
@endsection
