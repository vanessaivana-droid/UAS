@extends('layout')

@section('title', 'Login')

@section('content')
    <div class="auth-wrapper">
        <div class="card auth-card shadow-sm">
            <div class="card-body p-4 p-lg-5">
                <div class="text-center mb-4">
                    <h1 class="h3">Login SIAKAD</h1>
                    <p class="text-muted mb-0">Masuk dengan akun dosen atau mahasiswa.</p>
                </div>

                <form method="POST" action="{{ route('login.authenticate') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control @error('email') is-invalid @enderror" id="email" type="email"
                            name="email" value="{{ old('email') }}" autocomplete="email" autofocus required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" type="password" name="password"
                            autocomplete="current-password" required>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Login</button>
                </form>

                <p class="text-center text-muted small mt-4 mb-0">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>
@endsection
