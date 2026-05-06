@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Tambah Produk</h5>
    <a href="/produk" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card p-4" style="max-width:480px">
    <form method="POST" action="/produk">
        @csrf
        <div class="mb-3">
            <label class="form-label">Kode Produk</label>
            <input type="text" name="kode_produk" class="form-control" placeholder="PRD-001" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Stok Awal</label>
            <input type="number" name="jumlah_stok" class="form-control" value="0" min="0" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" min="0" step="100" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Satuan</label>
            <select name="satuan" class="form-select">
                <option>pcs</option>
                <option>kg</option>
                <option>liter</option>
                <option>box</option>
                <option>lusin</option>
            </select>
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection