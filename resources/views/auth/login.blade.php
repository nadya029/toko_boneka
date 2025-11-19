<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #e8f5e9; }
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
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-lg" style="width: 400px;">
        <div class="card-header text-center" style="background: transparent;">
            <h3 class="text-success"><i class="fas fa-user-circle"></i> Login</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('login.submit') }}">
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
                    <label for="email" class="text-success">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="form-group mb-3">
                    <label for="password" class="text-success">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Login</button>
            </form>
            <div class="mt-3 text-center">
                <a href="{{ route('register') }}" class="text-success">Belum punya akun? Register</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>