<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrder extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tgl_po' => 'date',
        'tgl_in' => 'date',
        'tgl_kirim' => 'date',
        'tgl_ttd' => 'date',
        'tgl_berkas_finance' => 'date',
        'tgl_invoice' => 'date',
    ];

    public const SELESAI = ['DELIVERED', 'COMPLETE'];

    public const TAHAP = [
        'BELUM_KIRIM'  => 'Belum terkirim',
        'MENUNGGU_TTD' => 'Terkirim, menunggu berkas TTD',
        'TTD'          => 'Berkas TTD, belum ke finance',
        'DI_FINANCE'   => 'Di finance, belum diinvoice',
        'DIINVOICE'    => 'Sudah diinvoice',
    ];

    /** Tahap ditentukan dari tanggal-tanggal yang sudah terisi (tahap terjauh menang). */
    public function getTahapAttribute(): string
    {
        if ($this->tgl_invoice || $this->no_invoice) return 'DIINVOICE';
        if ($this->tgl_berkas_finance) return 'DI_FINANCE';
        if ($this->tgl_ttd) return 'TTD';
        if (in_array($this->status, self::SELESAI, true)) return 'MENUNGGU_TTD';
        return 'BELUM_KIRIM';
    }

    public function scopeTahap($q, string $t)
    {
        $invoiced = fn ($w) => $w->whereNotNull('tgl_invoice')->orWhereNotNull('no_invoice');

        return match ($t) {
            'DIINVOICE'    => $q->where($invoiced),
            'DI_FINANCE'   => $q->whereNot($invoiced)->whereNotNull('tgl_berkas_finance'),
            'TTD'          => $q->whereNot($invoiced)->whereNull('tgl_berkas_finance')->whereNotNull('tgl_ttd'),
            'MENUNGGU_TTD' => $q->whereNot($invoiced)->whereNull('tgl_berkas_finance')->whereNull('tgl_ttd')
                                ->whereIn('status', self::SELESAI),
            'BELUM_KIRIM'  => $q->whereNot($invoiced)->whereNull('tgl_berkas_finance')->whereNull('tgl_ttd')
                                ->where(fn ($w) => $w->whereNull('status')->orWhereNotIn('status', self::SELESAI)),
            default        => $q,
        };
    }
}
