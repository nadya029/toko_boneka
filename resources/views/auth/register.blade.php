<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body { height: 100%; margin: 0; padding: 0; }
        body { background: #e8f5e9; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card {
            background: linear-gradient(135deg, #e8f5e9 0%, #a5d6a7 100%);
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(76,175,80,0.08);
        }
        .text-success { color: #388e3c !important; }
        .btn-success { background-color: #66bb6a; border: none; }
        .btn-success:hover { background-color: #388e3c; }
    </style>
</head>
<body>
    <div class="card shadow-lg mx-auto" style="width: 400px;">
        <div class="card-header text-center" style="background: transparent;">
            <h3 class="text-success"><i class="fas fa-user-plus"></i> Register</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group mb-3">
                    <label for="name" class="text-success">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label for="email" class="text-success">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label for="password" class="text-success">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label for="password_confirmation" class="text-success">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label class="text-success">Daftar Sebagai</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="role" id="roleUser" value="user" {{ old('role', 'user') === 'user' ? 'checked' : '' }}>
                            <label class="form-check-label text-success" for="roleUser">User</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="role" id="roleAdmin" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }}>
                            <label class="form-check-label text-success" for="roleAdmin">Admin</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100">Register</button>
            </form>
            <div class="mt-3 text-center">
                <a href="{{ route('login') }}" class="text-success">Sudah punya akun? Login</a>
            </div>
        </div>
    </div>
</body>
</html>