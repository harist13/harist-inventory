@extends('layouts.app')

@section('content')
<h5 class="mb-3">Dashboard</h5>

<div class="row g-3">
    <div class="col-6 col-md-3">
        <div class="card text-white bg-primary text-center p-3">
            <div class="fs-1">{{ \App\Models\Produk::count() }}</div>
            <div>Total Produk</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-success text-center p-3">
            <div class="fs-1">{{ \App\Models\Produk::sum('jumlah_stok') }}</div>
            <div>Total Stok</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-warning text-center p-3">
            <div class="fs-1">{{ \App\Models\Produk::where('jumlah_stok','<',10)->count() }}</div>
            <div>Stok Rendah</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-info text-center p-3">
            <div class="fs-1">{{ \App\Models\Pesanan::count() }}</div>
            <div>Total Pesanan</div>
        </div>
    </div>
</div>
@endsection