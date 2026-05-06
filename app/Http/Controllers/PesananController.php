<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with('produk')->latest()->paginate(10);
        $produk  = Produk::all();
        return view('pesanan.index', compact('pesanan', 'produk'));
    }

    public function create()
    {
        $produk = Produk::all();
        return view('pesanan.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id'    => 'required|exists:produk,id',
            'jumlah_pesan' => 'required|integer|min:1',
            'tipe'         => 'required|in:masuk,keluar',
            'keterangan'   => 'nullable|string',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($request->tipe === 'keluar' && $produk->jumlah_stok < $request->jumlah_pesan) {
            return back()->withErrors(['jumlah_pesan' => 'Stok tidak mencukupi!']);
        }

        $nomorPesanan = 'ORD-' . date('Ymd') . '-' . str_pad(Pesanan::count() + 1, 4, '0', STR_PAD_LEFT);

        Pesanan::create([
            'nomor_pesanan' => $nomorPesanan,
            'produk_id'     => $request->produk_id,
            'jumlah_pesan'  => $request->jumlah_pesan,
            'tipe'          => $request->tipe,
            'keterangan'    => $request->keterangan,
        ]);

        if ($request->tipe === 'masuk') {
            $produk->increment('jumlah_stok', $request->jumlah_pesan);
        } else {
            $produk->decrement('jumlah_stok', $request->jumlah_pesan);
        }

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'produk_id'    => 'required|exists:produk,id',
            'jumlah_pesan' => 'required|integer|min:1',
            'tipe'         => 'required|in:masuk,keluar',
            'keterangan'   => 'nullable|string',
        ]);

        $produkLama = Produk::findOrFail($pesanan->produk_id);
        if ($pesanan->tipe === 'masuk') {
            $produkLama->decrement('jumlah_stok', $pesanan->jumlah_pesan);
        } else {
            $produkLama->increment('jumlah_stok', $pesanan->jumlah_pesan);
        }

        $produkBaru = Produk::findOrFail($request->produk_id);
        if ($request->tipe === 'keluar' && $produkBaru->jumlah_stok < $request->jumlah_pesan) {
            if ($pesanan->tipe === 'masuk') {
                $produkLama->increment('jumlah_stok', $pesanan->jumlah_pesan);
            } else {
                $produkLama->decrement('jumlah_stok', $pesanan->jumlah_pesan);
            }
            return back()->withErrors(['jumlah_pesan' => 'Stok tidak mencukupi!']);
        }

        $pesanan->update([
            'produk_id'    => $request->produk_id,
            'jumlah_pesan' => $request->jumlah_pesan,
            'tipe'         => $request->tipe,
            'keterangan'   => $request->keterangan,
        ]);

        if ($request->tipe === 'masuk') {
            $produkBaru->increment('jumlah_stok', $request->jumlah_pesan);
        } else {
            $produkBaru->decrement('jumlah_stok', $request->jumlah_pesan);
        }

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil diperbarui!');
    }

    public function destroy(Pesanan $pesanan)
    {
        $produk = Produk::findOrFail($pesanan->produk_id);

        if ($pesanan->tipe === 'masuk') {
            $produk->decrement('jumlah_stok', $pesanan->jumlah_pesan);
        } else {
            $produk->increment('jumlah_stok', $pesanan->jumlah_pesan);
        }

        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus!');
    }
}