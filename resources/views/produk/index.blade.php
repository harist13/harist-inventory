@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Daftar Produk</h5>
    <a href="/produk/create" class="btn btn-primary btn-sm">+ Tambah</a>
</div>

<div class="card">
    <table class="table table-hover mb-0">
        <thead class="table-primary">
            <tr>
                <th>#</th><th>Kode</th><th>Nama</th>
                <th>Stok</th><th>Satuan</th><th>Harga</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($produk as $i => $p)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $p->kode_produk }}</td>
                <td>{{ $p->nama_produk }}</td>
                <td>
                    <span class="badge {{ $p->jumlah_stok < 10 ? 'bg-danger' : 'bg-success' }}">
                        {{ $p->jumlah_stok }}
                    </span>
                </td>
                <td>{{ $p->satuan }}</td>
                <td>Rp {{ number_format($p->harga,0,',','.') }}</td>
                <td>
                    <form method="POST" action="/produk/{{ $p->id }}/stok" class="d-inline-flex gap-1">
                        @csrf
                        <input type="number" name="jumlah" value="1" min="1"
                               class="form-control form-control-sm" style="width:55px">
                        <button name="aksi" value="tambah" class="btn btn-success btn-sm">+</button>
                        <button name="aksi" value="kurang" class="btn btn-warning btn-sm">-</button>
                    </form>
                    <form method="POST" action="/produk/{{ $p->id }}" class="d-inline"
                          onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $produk->links() }}</div>
@endsection