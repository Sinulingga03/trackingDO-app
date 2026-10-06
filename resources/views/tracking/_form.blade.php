@if ($errors->any())
    <div class="alert err">
        <ul>@foreach ($errors->all() as $e)
        <li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif

@php
    $f = fn($name) => old($name, $order->{$name} instanceof \Carbon\CarbonInterface ? $order->{$name}->format('Y-m-d') : $order->{$name});
@endphp

<div class="grid">
    <div><label>TIP</label><input name="tip" value="{{ $f('tip') }}" class="{{ $errors->has('tip') ? 'invalid' : '' }}">
    </div>
    <div><label>Tanggal PO</label><input type="date" name="tgl_po" value="{{ $f('tgl_po') }}"></div>
    <div><label>Kapal *</label><input name="ship" value="{{ $f('ship') }}" required
            class="{{ $errors->has('ship') ? 'invalid' : '' }}"></div>
    <div><label>Company</label><input name="company" value="{{ $f('company') }}"></div>
    <div><label>No PR</label><input name="pr_no" value="{{ $f('pr_no') }}"></div>
    <div><label>No PO</label><input name="po_no" value="{{ $f('po_no') }}"></div>
    <div><label>No urut</label><input type="number" name="no_urut" min="0" value="{{ $f('no_urut') }}"></div>
    <div class="full"><label>Item *</label><textarea name="item_name" rows="2" required
            class="{{ $errors->has('item_name') ? 'invalid' : '' }}">{{ $f('item_name') }}</textarea></div>
    <div><label>Qty</label><input type="number" step="0.01" min="0" name="qty" value="{{ $f('qty') }}"></div>
    <div><label>Unit</label><input name="unit" value="{{ $f('unit') }}"></div>
    <div><label>Tanggal IN</label><input type="date" name="tgl_in" value="{{ $f('tgl_in') }}"></div>
    <div><label>No DO</label><input name="no_do" value="{{ $f('no_do') }}"></div>
    <div>
        <label>Status</label>
        <input name="status" list="status-list" value="{{ $f('status') }}" placeholder="Kosong = belum diproses">
        <datalist id="status-list">
            @foreach (['DELIVERED', 'COMPLETE', 'IN PROGRESS', 'PARTIAL'] as $s)
            <option value="{{ $s }}">@endforeach
        </datalist>
    </div>
    <div><label>Tanggal kirim</label><input type="date" name="tgl_kirim" value="{{ $f('tgl_kirim') }}"></div>
    <div><label>PIC</label><input name="pic" value="{{ $f('pic') }}"></div>
    <div><label>Berkas PO &amp; DO ditandatangani (tanggal)</label><input type="date" name="tgl_ttd"
            value="{{ $f('tgl_ttd') }}"></div>
    <div><label>Berkas dikirim ke finance (tanggal)</label><input type="date" name="tgl_berkas_finance"
            value="{{ $f('tgl_berkas_finance') }}"></div>
</div>

<div style="margin-top:18px;display:flex;gap:8px">
    <button type="submit" class="btn green">Simpan</button>
    <a class="btn light" href="{{ route('tracking') }}">Batal</a>
</div>