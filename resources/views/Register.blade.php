@extends('layout')

@section('title', 'Daftar Akun')

@section('content')
    <div class="auth-wrapper">
        <div class="card auth-card shadow-sm">
            <div class="card-body p-4 p-lg-5">
                <div class="text-center mb-4">
                    <h1 class="h3">Daftar Akun</h1>
                    <p class="text-muted mb-0">Buat akun untuk mengakses layanan akademik.</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <input class="form-control" id="name" type="text" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="role">Peran</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="">Pilih peran</option>
                            <option value="dosen" @selected(old('role') === 'dosen')>Dosen</option>
                            <option value="mahasiswa" @selected(old('role') === 'mahasiswa')>Mahasiswa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" type="password" name="password" minlength="6" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <input class="form-control" id="password_confirmation" type="password"
                            name="password_confirmation" minlength="6" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Daftar</button>
                </form>

                <p class="text-center text-muted small mt-4 mb-0">
                    Sudah punya akun? <a href="{{ route('login') }}">Login</a>
                </p>
            </div>
        </div>
    </div>
@endsection
