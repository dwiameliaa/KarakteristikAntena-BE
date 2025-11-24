@extends('layouts.app')

@section('content')

<style>
    .auth-card {
        max-width: 450px;
        margin: 60px auto;
        background: #0F2545;
        padding: 30px;
        color: #EAF3FF;
        border-radius: 18px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.3);
    }
    .auth-title {
        font-size: 28px;
        font-weight: 800;
        text-align: center;
        margin-bottom: 20px;
    }
    .btn-auth {
        background: #4C8CFF;
        border: none;
        padding: 10px;
        border-radius: 12px;
        width: 100%;
        font-weight: 700;
        color: #fff;
    }
    .auth-link {
        color: #A8C7FF;
        text-decoration: none;
    }
    .auth-link:hover {
        color: #fff;
    }
</style>

<div class="auth-card">
    <h2 class="auth-title">Masuk</h2>

    <form method="POST" action="/login">
        @csrf

        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control mb-3" placeholder="Masukkan email" required>

        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control mb-3" placeholder="Masukkan password" required>

        <button class="btn-auth">Masuk</button>

        <p class="text-center mt-3">
            Belum punya akun?
            <a href="/register" class="auth-link">Daftar di sini</a>
        </p>
    </form>
</div>

@endsection
