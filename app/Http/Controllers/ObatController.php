<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::all();

        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        Obat::create($request->all());

        return redirect()->route('obat.index');
    }


    public function edit(string $id)
{
    $obat = Obat::findOrFail($id);

    return view('obat.edit', compact('obat'));
}

   public function update(Request $request, string $id)
{
    $obat = Obat::findOrFail($id);

    $obat->update([
        'nama' => $request->nama,
        'kode' => $request->kode,
        'jenis' => $request->jenis,
        'stok' => $request->stok,
        'satuan' => $request->satuan,
        'harga' => $request->harga,
        'expired_date' => $request->expired_date,
    ]);

    return redirect()->route('obat.index')
                     ->with('success', 'Data berhasil diupdate');
}

    public function destroy(string $id)
    {
        $obat = Obat::findOrFail($id);

        $obat->delete();

        return redirect()->route('obat.index');
    }
}