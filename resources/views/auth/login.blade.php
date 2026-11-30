<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Company Profile Tangsel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="card-body">
                        <h3 class="fw-bold text-center text-success mb-4">Login Admin</h3>

                        @if($errors->any())
                            <div class="alert alert-danger py-2 small">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success py-2 small">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('login.submit') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold">Email address</label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-control"
                                       placeholder="name@example.com"
                                       value="{{ old('email', 'azkasr836@gmail.com') }}"
                                       required
                                       autofocus>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Password"
                                       required>
                            </div>

                            <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                                Login
                            </button>
                        </form>

                        <div class="text-center text-muted small mt-4">
                            <div>Email : azkasr836@gmail.com</div>
                            <div>Password : PASSWORD123</div>
                            <div class="mt-2 fw-medium">Dinas Perumahan Rakyat, Kawasan Permukiman dan Pertanahan — Kota Tangerang Selatan</div>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ url('/') }}" class="text-success text-decoration-none small">
                                ← Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>