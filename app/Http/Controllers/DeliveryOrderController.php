<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use Illuminate\Http\Request;

class DeliveryOrderController extends Controller
{
    private function rules(): array
    {
        return [
            'tip'       => 'nullable|string|max:50',
            'tgl_po'    => 'nullable|date',
            'ship'      => 'required|string|max:255',
            'company'   => 'nullable|string|max:255',
            'pr_no'     => 'nullable|string|max:255',
            'po_no'     => 'nullable|string|max:255',
            'no_urut'   => 'nullable|integer|min:0',
            'item_name' => 'required|string',
            'qty'       => 'nullable|numeric|min:0',
            'unit'      => 'nullable|string|max:50',
            'tgl_in'    => 'nullable|date',
            'no_do'     => 'nullable|string|max:255',
            'status'    => 'nullable|string|max:50',
            'tgl_kirim' => 'nullable|date',
            'pic'       => 'nullable|string|max:50',
            'tgl_ttd'            => 'nullable|date',
            'tgl_berkas_finance' => 'nullable|date',
        ];
    }

    public function create()
    {
        return view('tracking.create', ['order' => new DeliveryOrder()]);
    }

    public function store(Request $request)
    {
        DeliveryOrder::create($this->clean($request->validate($this->rules())));

        return redirect()->route('tracking')->with('ok', 'Data DO berhasil ditambahkan.');
    }

    public function edit(DeliveryOrder $order)
    {
        return view('tracking.edit', compact('order'));
    }

    public function update(Request $request, DeliveryOrder $order)
    {
        $order->update($this->clean($request->validate($this->rules())));

        return redirect()->route('tracking')->with('ok', 'Data DO berhasil diperbarui.');
    }

    public function destroy(DeliveryOrder $order)
    {
        $order->delete();

        return redirect()->back()->with('ok', 'Data DO berhasil dihapus.');
    }

    // Khusus finance/admin: isi data invoice
    public function invoice(DeliveryOrder $order)
    {
        return view('tracking.invoice', compact('order'));
    }

    public function updateInvoice(Request $request, DeliveryOrder $order)
    {
        $data = $request->validate([
            'no_invoice'  => 'nullable|string|max:255',
            'tgl_invoice' => 'nullable|date',
        ]);

        $order->update(array_map(fn ($v) => $v === '' ? null : $v, $data));

        return redirect()->route('tracking')->with('ok', 'Data invoice berhasil disimpan.');
    }

    private function clean(array $data): array
    {
        if (!empty($data['status'])) {
            $data['status'] = strtoupper(trim($data['status']));
        }

        return array_map(fn ($v) => $v === '' ? null : $v, $data);
    }
}
