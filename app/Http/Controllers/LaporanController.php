<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pesanan;

class LaporanController extends Controller
{
    public function index()
    {
        $totalProduk      = Produk::count();
        $totalStok        = Produk::sum('jumlah_stok');
        $totalNilaiStok   = Produk::selectRaw('SUM(jumlah_stok * harga) as nilai')->value('nilai');
        $stokRendah       = Produk::where('jumlah_stok', '<', 10)->get();
        $produk           = Produk::all();
        $totalPesananMasuk = Pesanan::where('tipe', 'masuk')->count();
        $totalPesananKeluar= Pesanan::where('tipe', 'keluar')->count();

        return view('laporan.index', compact(
            'totalProduk', 'totalStok', 'totalNilaiStok',
            'stokRendah', 'produk', 'totalPesananMasuk', 'totalPesananKeluar'
        ));
    }
}