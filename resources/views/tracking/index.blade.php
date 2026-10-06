@extends('layouts.app')
@section('title', 'Tracking DO')
@section('content')
    @php
        $role = auth()->user()->role;
        $bisaEdit = in_array($role, ['admin', 'logistik'], true);
        $bisaInvoice = in_array($role, ['admin', 'finance'], true);
        $statusList = ['COMPLETE', 'DELIVERED', 'PARTIAL', 'IN PROGRESS'];
    @endphp

    <div class="toolbar">
        <div class="cards" style="margin:0">
            <a class="card {{ request('berkas') === 'menunggu_invoice' ? 'on' : '' }}"
                href="{{ route('tracking', ['berkas' => 'menunggu_invoice']) }}">
                <b>{{ number_format($menungguInvoice) }}</b><span>TTD, menunggu invoice</span>
            </a>
            @foreach ($stats as $st => $n)
                <a class="card {{ request('status') === ($st ?: 'BELUM') ? 'on' : '' }}"
                    href="{{ route('tracking', ['status' => $st ?: 'BELUM']) }}">
                    <b>{{ number_format($n) }}</b><span>{{ $st ?: 'Belum diproses' }}</span>
                </a>
            @endforeach
        </div>
        @if ($bisaEdit)
            <div style="display:flex;gap:8px">
                <a class="btn" href="{{ route('import.index') }}">Import CSV</a>
                <a class="btn green" href="{{ route('do.create') }}">+ Tambah DO</a>
            </div>
        @endif
    </div>

    <form class="filter" method="get">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari item, PO, PR, No DO, No invoice, kapal...">
        <select name="berkas">
            <option value="">Semua berkas</option>
            <option value="menunggu_invoice" {{ request('berkas') === 'menunggu_invoice' ? 'selected' : '' }}>Sudah TTD, menunggu
                invoice</option>
        </select>
        <select name="tip">
            <option value="">Semua TIP</option>
            @foreach ($opt['tip'] as $v)
            <option {{ request('tip') === $v ? 'selected' : '' }}>{{ $v }}</option>@endforeach
        </select>
        <select name="ship">
            <option value="">Semua kapal</option>
            @foreach ($opt['ship'] as $v)
            <option {{ request('ship') === $v ? 'selected' : '' }}>{{ $v }}</option>@endforeach
        </select>
        <select name="status">
            <option value="">Semua status kirim</option>
            @foreach (array_merge($statusList, ['BELUM']) as $v)
                <option value="{{ $v }}" {{ request('status') === $v ? 'selected' : '' }}>{{ $v === 'BELUM' ? 'Belum diproses' : $v }}
                </option>
            @endforeach
        </select>
        <select name="pic">
            <option value="">Semua PIC</option>
            @foreach ($opt['pic'] as $v)
            <option {{ request('pic') === $v ? 'selected' : '' }}>{{ $v }}</option>@endforeach
        </select>
        <button type="submit">Filter</button>
        <a class="btn light" href="{{ route('tracking') }}">Reset</a>
    </form>

    <p style="color:#6b7280;margin:0 0 8px">{{ number_format($orders->total()) }} item sesuai filter</p>

    <div class="wrap">
        <table>
            <thead>
                <tr>
                    <th>TIP</th>
                    <th>Tgl PO</th>
                    <th>Kapal</th>
                    <th>Company</th>
                    <th>PR / PO</th>
                    <th>No</th>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>In</th>
                    <th>No DO</th>
                    <th>Status</th>
                    <th>Tgl Kirim</th>
                    <th>PIC</th>
                    <th>Berkas</th>
                    <th>Invoice</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                    <tr>
                        <td>{{ $o->tip }}</td>
                        <td>{{ $o->tgl_po?->format('d/m/Y') }}</td>
                        <td>{{ $o->ship }}</td>
                        <td>{{ $o->company }}</td>
                        <td>{{ $o->pr_no }}<br><small>{{ $o->po_no }}</small></td>
                        <td>{{ $o->no_urut }}</td>
                        <td>{{ $o->item_name }}</td>
                        <td>{{ $o->qty !== null ? rtrim(rtrim(number_format($o->qty, 2, ',', '.'), '0'), ',') : '' }}
                            {{ $o->unit }}</td>
                        <td>{{ $o->tgl_in?->format('d/m/Y') }}</td>
                        <td>{{ $o->no_do }}</td>
                        <td>
                            @php $st = $o->status ?: 'BELUM'; @endphp
                            <span class="badge {{ str_replace(' ', '', $st) }}">{{ $o->status ?: 'Belum diproses' }}</span>
                        </td>
                        <td>{{ $o->tgl_kirim?->format('d/m/Y') }}</td>
                        <td>{{ $o->pic }}</td>
                        <td>
                            <small>TTD: {{ $o->tgl_ttd?->format('d/m/Y') ?: '-' }}<br>Finance:
                                {{ $o->tgl_berkas_finance?->format('d/m/Y') ?: '-' }}</small>
                        </td>
                        <td>{{ $o->no_invoice }}<br><small>{{ $o->tgl_invoice?->format('d/m/Y') }}</small></td>
                        <td>
                            <div class="actions">
                                @if ($bisaEdit)
                                    <a class="btn sm" href="{{ route('do.edit', $o) }}">Edit</a>
                                @endif
                                @if ($bisaInvoice)
                                    <a class="btn sm green" href="{{ route('do.invoice', $o) }}">Invoice</a>
                                @endif
                                @if ($bisaEdit)
                                    <form method="post" action="{{ route('do.destroy', $o) }}"
                                        onsubmit="return confirm('Hapus data DO ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn sm red">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="16" style="text-align:center;padding:30px;color:#6b7280">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">
        @if ($orders->previousPageUrl())<a class="btn light" href="{{ $orders->previousPageUrl() }}">&laquo;
        Sebelumnya</a>@endif
        <span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}</span>
        @if ($orders->nextPageUrl())<a class="btn light" href="{{ $orders->nextPageUrl() }}">Berikutnya &raquo;</a>@endif
    </div>

@endsection