<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;

class StokController extends Controller
{
    public function scan()
    {
        return view('stok.scan');
    }

    public function tambah(Request $request)
    {
        $obat = Obat::where('barcode', $request->barcode)->first();

        if (!$obat) {
            return back()->with('error', 'Obat tidak ditemukan');
        }

        $obat->stok += $request->jumlah;
        $obat->save();

        return back()->with('success', 'Stok berhasil ditambahkan');
    }
}