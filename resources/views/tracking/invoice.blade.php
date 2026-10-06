@extends('layouts.app')
@section('title', 'Data invoice')
@section('content')
  <h2>Data invoice</h2>
  <div class="formbox">
    <p style="margin-top:0">
      <b>{{ $order->ship }}</b> &middot; PO {{ $order->po_no }} &middot; DO {{ $order->no_do ?: '-' }}<br>
      {{ $order->item_name }}<br>
      <small>Berkas TTD: {{ $order->tgl_ttd?->format('d/m/Y') ?: '-' }} &middot; Ke finance: {{ $order->tgl_berkas_finance?->format('d/m/Y') ?: '-' }}</small>
    </p>
    @if ($errors->any())
      <div class="alert err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form method="post" action="{{ route('do.invoice.update', $order) }}">
      @csrf
      @method('PUT')
      <div class="grid">
        <div><label>No invoice</label><input name="no_invoice" value="{{ old('no_invoice', $order->no_invoice) }}"></div>
        <div><label>Tanggal invoice</label><input type="date" name="tgl_invoice" value="{{ old('tgl_invoice', $order->tgl_invoice?->format('Y-m-d')) }}"></div>
      </div>
      <div style="margin-top:18px;display:flex;gap:8px">
        <button type="submit" class="btn green">Simpan</button>
        <a class="btn light" href="{{ route('tracking') }}">Batal</a>
      </div>
    </form>
  </div>
@endsection
