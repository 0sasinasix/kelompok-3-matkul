@extends('layouts.app')

@section('title', 'Masuk Petugas')

@section('content')
    <div class="login-page">
        <div class="card content-card login-card">
            <div class="card-body p-4 p-md-5">
                <div class="mb-4">
                    <div class="small text-clinic fw-semibold text-uppercase">Sistem Antrean Klinik</div>
                    <h1 class="h3 mt-2 mb-1">Masuk petugas</h1>
                    <p class="text-secondary mb-0">Gunakan akun simulasi SSO untuk lingkungan lokal.</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password">Kata sandi</label>
                        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="current-password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Masuk</button>
                </form>

                <div class="alert alert-warning small mt-4 mb-0" role="note">
                    Akun demo hanya untuk localhost. Jalankan <code>php artisan db:seed</code> untuk membuat akun simulasi.
                </div>
            </div>
        </div>
    </div>
@endsection
