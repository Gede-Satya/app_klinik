<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan.index');
    }

    public function scan(Request $request)
    {
        $obat = Obat::where('barcode', $request->barcode)->first();

        if (!$obat) {
            return back()->with('error', 'Barcode tidak ditemukan');
        }

        // otomatis tambah 1
        $obat->stok += 1;

        $obat->save();

        return back()->with('success', $obat->nama . ' berhasil discan');
    }
}