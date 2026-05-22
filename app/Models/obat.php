<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class obat extends Model
{
 protected $fillable = [
    'nama',
    'kode',
    'barcode',
    'jenis',
    'stok',
    'satuan',
    'harga',
    'tanggal_masuk',
    'expired_date',
];
}
