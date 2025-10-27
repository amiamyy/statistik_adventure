@extends('layouts.guest')

@section('title', 'Register - Statistik Adventure')

@section('content')
<div class="card animate-slide-up">
    <div class="card-body">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="text-6xl mb-4">📊</div>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Bergabung!</h2>
            <p class="text-gray-600">Buat akun dan mulai petualangan</p>
        </div>

        <!-- Register Form -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-input @error('name') border-red-500 @enderror"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    placeholder="Nama lengkap Anda"
                >
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-input @error('email') border-red-500 @enderror"
                    value="{{ old('email') }}"
                    required
                    placeholder="nama@email.com"
                >
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-input @error('password') border-red-500 @enderror"
                    required
                    placeholder="Minimal 8 karakter"
                >
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-input"
                    required
                    placeholder="Ulangi password"
                >
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full btn btn-primary btn-lg mb-4">
                🚀 Daftar Sekarang
            </button>

            <!-- Login Link -->
            <p class="text-center text-gray-600 text-sm">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                    Login di sini
                </a>
            </p>
        </form>
    </div>
</div>
@endsection
