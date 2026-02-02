@extends('layouts.auth')

@section('title', 'Masuk - POS Aurora')

@section('content')
<div class="auth-card" data-aos="fade-up" data-aos-duration="1000">
    <div class="auth-header">
        <div class="auth-logo">
            <i class="bi bi-layers"></i>
        </div>
        <h2 class="auth-title">Selamat Datang</h2>
        <p class="auth-subtitle">Masuk ke akun POS Aurora Anda</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-aurora danger">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <div>
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                   id="email" name="email" value="{{ old('email') }}" 
                   placeholder="Masukkan email Anda" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                   id="password" name="password" 
                   placeholder="Masukkan password Anda" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="remember" name="remember">
            <label class="form-check-label" for="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn-aurora primary">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Masuk
        </button>
    </form>

    <div class="auth-divider">
        <span>atau</span>
    </div>

    <div class="text-center">
        <p class="mb-0">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
