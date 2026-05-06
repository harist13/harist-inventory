<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::latest()->paginate(10);
        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk'  => 'required|string|max:255',
            'kode_produk'  => 'required|string|unique:produk',
            'jumlah_stok'  => 'required|integer|min:0',
            'harga'        => 'required|numeric|min:0',
            'satuan'       => 'required|string',
        ]);

        Produk::create($request->all());

        return redirect()->route('produk.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect()->route('produk.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }

    public function sesuaikanStok(Request $request, Produk $produk)
    {
        $request->validate([
            'jumlah'  => 'required|integer|min:1',
            'aksi'    => 'required|in:tambah,kurang',
        ]);

        if ($request->aksi === 'tambah') {
            $produk->increment('jumlah_stok', $request->jumlah);
        } else {
            if ($produk->jumlah_stok < $request->jumlah) {
                return back()->withErrors(['jumlah' => 'Stok tidak mencukupi!']);
            }
            $produk->decrement('jumlah_stok', $request->jumlah);
        }

        return back()->with('success', 'Stok berhasil diperbarui!');
    }
}