{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4">
    <a class="navbar-brand fw-bold" href="/dashboard">Harist-Inventory</a>
    <div>
        <a href="/produk" class="text-white me-3 text-decoration-none">Produk</a>
        <a href="/pesanan" class="text-white me-3 text-decoration-none">Pesanan</a>
        <a href="/laporan" class="text-white me-3 text-decoration-none">Laporan</a>
        <form method="POST" action="/logout" class="d-inline">
            @csrf
            <button class="btn btn-outline-light btn-sm">Keluar</button>
        </form>
    </div>
</nav>

<div class="container mt-4" style="max-width:960px">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>