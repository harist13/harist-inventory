@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Buat Pesanan</h5>
    <a href="/pesanan" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card p-4" style="max-width:480px">
    <form method="POST" action="/pesanan">
        @csrf
        <div class="mb-3">
            <label class="form-label">Produk</label>
            <select name="produk_id" class="form-select" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($produk as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->nama_produk }} (Stok: {{ $p->jumlah_stok }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah_pesan" class="form-control" min="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" class="form-select" required>
                <option value="masuk">Stok Masuk</option>
                <option value="keluar">Stok Keluar</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Keterangan (opsional)</label>
            <textarea name="keterangan" class="form-control" rows="2"></textarea>
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection