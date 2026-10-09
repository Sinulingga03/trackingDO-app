<?php

namespace App\Services;

use App\Models\DeliveryOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DoImporter
{
    // Urutan kolom CSV (kolom A sampai O)
    private const MAP = [
        'tip' => 0, 'tgl_po' => 1, 'ship' => 2, 'company' => 3, 'pr_no' => 4,
        'po_no' => 5, 'no_urut' => 6, 'item_name' => 7, 'qty' => 8, 'unit' => 9,
        'tgl_in' => 10, 'no_do' => 11, 'status' => 12, 'tgl_kirim' => 13, 'pic' => 14,
    ];

    /**
     * Baca CSV lalu tambah baris baru / perbarui baris yang sudah ada.
     * $apply = false hanya menghitung (pratinjau), tidak menulis ke database.
     * Data yang tidak ada di CSV (tanggal TTD, berkas finance, invoice) tidak disentuh,
     * dan sel CSV yang kosong tidak menimpa isian yang sudah ada.
     */
    public function run(string $path, bool $apply): array
    {
        $keyCols = config('import.key', ['po_no', 'no_urut']);
        $skip = (int) config('import.lewati', 2);

        $stats = [
            'baru' => 0, 'diperbarui' => 0, 'sama' => 0, 'dobel' => 0,
            'dilewati' => [], 'contoh' => [],
        ];

        $work = function () use ($path, $apply, $keyCols, $skip, &$stats) {
            $fh = fopen($path, 'r');
            $first = (string) fgets($fh);
$header = (string) fgets($fh);
rewind($fh);
$sample = $header !== '' ? $header : $first;
$delim = substr_count($sample, ';') > substr_count($sample, ',') ? ';' : ',';

            $existing = [];
            foreach (DeliveryOrder::all() as $o) {
                $k = $this->key($o->only($keyCols));
                if ($k !== null) {
                    $existing[$k] = $o;
                }
            }

            $seen = [];
            $row = 0;

            while (($r = fgetcsv($fh, 0, $delim)) !== false) {
                $row++;
                if ($row <= $skip) continue;

                $data = $this->parse($r);
                if ($data['ship'] === null && $data['item_name'] === null) continue; // baris kosong

                $k = $this->key(collect($keyCols)->mapWithKeys(fn ($c) => [$c => $data[$c]])->all());
                if ($k === null) {
                    $stats['dilewati'][] = $row; // kolom kunci kosong
                    continue;
                }

                $changes = array_filter($data, fn ($v) => $v !== null);

                // Kunci yang sama muncul lagi di file yang sama
                if (isset($seen[$k])) {
                    $stats['dobel']++;
                    $m = $existing[$k];
                    $m->fill($changes);
                    if ($apply && $m->isDirty()) $m->save();
                    continue;
                }
                $seen[$k] = true;

                if (isset($existing[$k])) {
                    $m = $existing[$k];
                    $m->fill($changes);
                    if ($m->isDirty()) {
                        $stats['diperbarui']++;
                        $this->contoh($stats, 'Diperbarui', $m, array_keys($m->getDirty()));
                        if ($apply) $m->save();
                    } else {
                        $stats['sama']++;
                    }
                } else {
                    $stats['baru']++;
                    $m = $apply ? DeliveryOrder::create($data) : new DeliveryOrder($data);
                    $existing[$k] = $m;
                    $this->contoh($stats, 'Baru', $m, []);
                }
            }
            fclose($fh);
        };

        $apply ? DB::transaction($work) : $work();

        return $stats;
    }

    private function parse(array $r): array
    {
        $r = array_pad($r, 15, null);
        $o = [];
        foreach (self::MAP as $col => $i) {
            $o[$col] = $this->s($r[$i]);
        }

        $o['no_urut'] = is_numeric($o['no_urut']) ? (int) $o['no_urut'] : null;

        $q = str_replace(',', '.', (string) $o['qty']);
        $o['qty'] = is_numeric($q) ? number_format((float) $q, 2, '.', '') : null;

        foreach (['tgl_po', 'tgl_in', 'tgl_kirim'] as $c) {
            $o[$c] = $this->d($o[$c]);
        }

        $o['status'] = $o['status'] ? strtoupper($o['status']) : null;

        return $o;
    }

    private function key(array $vals): ?string
    {
        $parts = [];
        foreach ($vals as $v) {
            $v = strtolower(trim((string) $v));
            if ($v === '') return null;
            $parts[] = $v;
        }

        return $parts ? implode('|', $parts) : null;
    }

    private function contoh(array &$stats, string $jenis, $m, array $kolom): void
    {
        $n = count(array_filter($stats['contoh'], fn ($c) => $c['jenis'] === $jenis));
        if ($n >= 5) return;

        $stats['contoh'][] = [
            'jenis' => $jenis,
            'po'    => $m->po_no,
            'urut'  => $m->no_urut,
            'item'  => $m->item_name,
            'kolom' => $kolom,
        ];
    }

    private function s($v): ?string
    {
        $v = trim((string) $v);
        return $v === '' ? null : $v;
    }

    private function d(?string $v): ?string
    {
        if ($v === null) return null;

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
