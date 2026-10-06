<?php

namespace App\Console\Commands;

use App\Models\DeliveryOrder;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ImportDo extends Command
{
    protected $signature = 'do:import {file : Path file CSV}
                        {--tambah : Tambahkan data tanpa menghapus data lama}
                        {--lewati=2 : Jumlah baris awal yang dilewati (judul + header)}';
    protected $description = 'Import data tracking DO dari CSV (menggantikan data lama)';

    public function handle(): int
    {
        $path = $this->argument('file');
        if (!is_file($path)) {
            $this->error("File tidak ditemukan: $path");
            return 1;
        }

        $fh = fopen($path, 'r');
        $first = fgets($fh);
        rewind($fh);
        // Excel versi Indonesia biasanya memakai titik koma sebagai pemisah
        $delim = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';

        if (!$this->option('tambah')) {
        DeliveryOrder::truncate();
}

        $row = 0;
        $batch = [];
        $total = 0;
        $now = now();

        while (($r = fgetcsv($fh, 0, $delim)) !== false) {
            $row++;
            if ($row <= (int) $this->option('lewati')) continue;

            $r = array_pad($r, 15, null);
            $ship = trim((string) $r[2]);
            $item = trim((string) $r[7]);
            if ($ship === '' && $item === '') continue;

            $qty = str_replace(',', '.', trim((string) $r[8]));

            $batch[] = [
                'tip'        => $this->s($r[0]),
                'tgl_po'     => $this->d($r[1]),
                'ship'       => $this->s($r[2]),
                'company'    => $this->s($r[3]),
                'pr_no'      => $this->s($r[4]),
                'po_no'      => $this->s($r[5]),
                'no_urut'    => is_numeric($r[6]) ? (int) $r[6] : null,
                'item_name'  => $this->s($r[7]),
                'qty'        => is_numeric($qty) ? $qty : null,
                'unit'       => $this->s($r[9]),
                'tgl_in'     => $this->d($r[10]),
                'no_do'      => $this->s($r[11]),
                'status'     => $this->s($r[12]) ? strtoupper($this->s($r[12])) : null,
                'tgl_kirim'  => $this->d($r[13]),
                'pic'        => $this->s($r[14]),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= 500) {
                DeliveryOrder::insert($batch);
                $total += count($batch);
                $batch = [];
            }
        }

        if ($batch) {
            DeliveryOrder::insert($batch);
            $total += count($batch);
        }
        fclose($fh);

        $this->info("Selesai. $total baris diimport.");
        return 0;
    }

    private function s($v): ?string
    {
        $v = trim((string) $v);
        return $v === '' ? null : $v;
    }

    private function d($v): ?string
    {
        $v = trim((string) $v);
        if ($v === '') return null;

        // Ubah urutan format di bawah kalau tanggal di CSV kamu bulan/hari/tahun
        foreach (['j/n/Y', 'j-n-Y', 'Y-m-d'] as $f) {
            try {
                return Carbon::createFromFormat($f, $v)->startOfDay()->toDateString();
            } catch (\Throwable $e) {
            }
        }
        return null;
    }
}
