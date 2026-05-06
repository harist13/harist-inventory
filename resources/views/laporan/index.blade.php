@extends('layouts.app')

@section('content')
<h5 class="mb-3">Laporan Inventaris</h5>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card text-white bg-primary text-center p-3">
            <div class="fs-2">{{ $totalProduk }}</div>
            <div>Jenis Produk</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success text-center p-3">
            <div class="fs-2">{{ number_format($totalStok) }}</div>
            <div>Total Stok</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info text-center p-3">
            <div class="fs-5 fw-bold">Rp {{ number_format($totalNilaiStok,0,',','.') }}</div>
            <div>Nilai Stok</div>
        </div>
    </div>
</div>

@if($stokRendah->count())
    <div class="alert alert-warning">
        ⚠️ <strong>Stok rendah (&lt;10):</strong>
        @foreach($stokRendah as $s)
            <span class="badge bg-danger ms-1">{{ $s->nama_produk }} ({{ $s->jumlah_stok }})</span>
        @endforeach
    </div>
@endif

<div class="card mb-3">
    <table class="table table-hover mb-0">
        <thead class="table-secondary">
            <tr>
                <th>Nama Produk</th><th>Kode</th><th>Stok</th>
                <th>Satuan</th><th>Harga</th><th>Nilai Stok</th>
            </tr>
        </thead>
        <tbody>
        @foreach($produk as $p)
            <tr>
                <td>{{ $p->nama_produk }}</td>
                <td>{{ $p->kode_produk }}</td>
                <td>{{ $p->jumlah_stok }}</td>
                <td>{{ $p->satuan }}</td>
                <td>Rp {{ number_format($p->harga,0,',','.') }}</td>
                <td>Rp {{ number_format($p->jumlah_stok * $p->harga,0,',','.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="row g-3">
    <div class="col-6">
        <div class="card text-white bg-success text-center p-3">
            <div class="fs-2">{{ $totalPesananMasuk }}</div>
            <div>Pesanan Masuk</div>
        </div>
    </div>
    <div class="col-6">
        <div class="card text-white bg-danger text-center p-3">
            <div class="fs-2">{{ $totalPesananKeluar }}</div>
            <div>Pesanan Keluar</div>
        </div>
    </div>
</div>
@endsection