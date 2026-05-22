<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Daftar;

class DaftarController extends Controller
{
    public function index()
    {
        $pendaftaran = Daftar::with(['pasien', 'poli'])->latest()->paginate(10);
        return view('daftar_index', compact('pendaftaran'));
    }

    public function create()
    {
        $pasien = Pasien::all();
        $poli = Poli::all();
        return view('daftar_create', compact('pasien', 'poli'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'poli_id' => 'required|exists:polis,id',
            'keluhan' => 'required',
        ]);

        Daftar::create($request->all());

        return redirect()->route('daftar.index')->with('pesan', 'Pendaftaran berhasil disimpan!');
    }

    public function show(string $id)
    {
        $daftar = Daftar::with(['pasien', 'poli'])->findOrFail($id);
        return view('daftar_show', compact('daftar'));
    }

    public function edit(string $id)
    {
        $daftar = Daftar::findOrFail($id);
        $pasien = Pasien::all();
        $poli = Poli::all();
        return view('daftar_edit', compact('daftar', 'pasien', 'poli'));
    }

    public function update(Request $request, string $id)
    {
        // Tambahkan logika update di sini jika diperlukan
    }

    public function destroy(string $id)
    {
        $daftar = Daftar::findOrFail($id);
        $daftar->delete();

        return redirect()->route('daftar.index')->with('pesan', 'Data pendaftaran berhasil dihapus!');
    }
}