<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $q = DeliveryOrder::query();

        if ($s = $request->query('q')) {
            $q->where(function ($w) use ($s) {
                $w->where('item_name', 'like', "%$s%")
                  ->orWhere('po_no', 'like', "%$s%")
                  ->orWhere('pr_no', 'like', "%$s%")
                  ->orWhere('no_do', 'like', "%$s%")
                  ->orWhere('no_invoice', 'like', "%$s%")
                  ->orWhere('ship', 'like', "%$s%");
            });
        }

        foreach (['tip', 'ship', 'pic'] as $f) {
            if ($v = $request->query($f)) {
                $q->where($f, $v);
            }
        }

        if ($st = $request->query('status')) {
            $st === 'BELUM' ? $q->whereNull('status') : $q->where('status', $st);
        }

        // Berkas DO sudah kembali & ditandatangani, belum ada invoice
        $menungguInvoiceAktif = $request->query('berkas') === 'menunggu_invoice';
        if ($menungguInvoiceAktif) {
            $q->whereNotNull('tgl_ttd')->whereNull('no_invoice')->whereNull('tgl_invoice');
        }

        $orders = $q
            ->when(
                $menungguInvoiceAktif,
                fn ($x) => $x->orderBy('tgl_ttd'),          // yang paling lama menunggu di atas
                fn ($x) => $x->orderByDesc('tgl_po')
            )
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        $stats = DeliveryOrder::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $menungguInvoice = DeliveryOrder::whereNotNull('tgl_ttd')
            ->whereNull('no_invoice')->whereNull('tgl_invoice')->count();

        $opt = [
            'tip'  => DeliveryOrder::whereNotNull('tip')->distinct()->orderBy('tip')->pluck('tip'),
            'ship' => DeliveryOrder::whereNotNull('ship')->distinct()->orderBy('ship')->pluck('ship'),
            'pic'  => DeliveryOrder::whereNotNull('pic')->distinct()->orderBy('pic')->pluck('pic'),
        ];

        return view('tracking.index', compact('orders', 'stats', 'opt', 'menungguInvoice'));
    }
}
