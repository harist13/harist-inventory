<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'nama_produk',
        'kode_produk',
        'jumlah_stok',
        'harga',
        'satuan',
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'produk_id');
    }
}