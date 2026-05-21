<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\Poli;

class DaftarController extends Controller
{
    public function index()
    {
        // Untuk sementara kita return view saja agar tidak error
        // Kedepannya ini akan berisi $daftar = Daftar::all();
        return view('daftar_index');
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
            'pasien_id' => 'required',
            'poli_id' => 'required',
            'keluhan' => 'required',
        ]);

        // Logika simpan ke database (Daftar::create($request->all())) bisa ditaruh di sini

        return back()->with('pesan', 'Pendaftaran berhasil disimpan!');
    }
}