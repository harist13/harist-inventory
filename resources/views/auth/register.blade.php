{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="mx-auto card p-4 shadow-sm" style="max-width:380px">
        <h5 class="text-center text-primary mb-3">Login Inventory harist</h5>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)<div> {{ $e }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="/register">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Daftar</button>
        </form>
        <p class="text-center mt-3 small">
            Sudah punya akun? <a href="/login">Login</a>
        </p>
    </div>
</div>
</body>
</html>