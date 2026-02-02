@extends('layouts.auth')

@section('title', 'Daftar - POS Aurora')

@section('content')
<div class="auth-card" data-aos="fade-up" data-aos-duration="1000">
    <div class="auth-header">
        <div class="auth-logo">
            <i class="bi bi-layers"></i>
        </div>
        <h2 class="auth-title">Buat Akun Baru</h2>
        <p class="auth-subtitle">Bergabung dengan POS Aurora</p>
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

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                   id="name" name="name" value="{{ old('name') }}" 
                   placeholder="Masukkan nama lengkap Anda" required autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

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

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input type="password" class="form-control" 
                   id="password_confirmation" name="password_confirmation" 
                   placeholder="Masukkan ulang password Anda" required>
        </div>

        <button type="submit" class="btn-aurora primary">
            <i class="bi bi-person-plus me-2"></i>
            Daftar
        </button>
    </form>

    <div class="auth-divider">
        <span>atau</span>
    </div>

    <div class="text-center">
        <p class="mb-0">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="auth-link">Masuk sekarang</a>
        </p>
    </div>
</div>
@endsection
