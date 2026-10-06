<?php

namespace App\Http\Controllers;

use App\Services\DoImporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportController extends Controller
{
    public function index()
    {
        return view('import.index', ['key' => config('import.key')]);
    }

    public function preview(Request $request, DoImporter $importer)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:51200', function ($attr, $val, $fail) {
                if (!in_array(strtolower($val->getClientOriginalExtension()), ['csv', 'txt'], true)) {
                    $fail('File harus berformat .csv');
                }
            }],
        ]);

        set_time_limit(180);

        if ($old = session('import_file')) {
            Storage::delete($old);
        }

        $path = $request->file('file')->storeAs('imports', Str::random(40) . '.csv');
        session(['import_file' => $path]);

        $stats = $importer->run(Storage::path($path), false);

        return view('import.preview', ['stats' => $stats, 'key' => config('import.key')]);
    }

    public function apply(Request $request, DoImporter $importer)
    {
        $path = session('import_file');

        if (!$path || !Storage::exists($path)) {
            return redirect()->route('import.index')
                ->withErrors(['file' => 'Sesi unggah habis. Unggah ulang filenya.']);
        }

        set_time_limit(300);

        $s = $importer->run(Storage::path($path), true);

        Storage::delete($path);
        session()->forget('import_file');

        return redirect()->route('tracking')->with('ok', sprintf(
            'Import selesai: %d baru, %d diperbarui, %d tidak berubah, %d dilewati.',
            $s['baru'], $s['diperbarui'], $s['sama'], count($s['dilewati'])
        ));
    }
}
