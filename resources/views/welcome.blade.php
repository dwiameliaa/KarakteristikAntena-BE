@extends('layouts.app')

@section('content')

<style>
    .hero-section {
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 40px 20px;
    }

    .hero-title {
        font-size: 48px;
        font-weight: 800;
        color: #0A1A33;
        margin-top: 20px;
    }

    .hero-subtitle {
        max-width: 650px;
        font-size: 18px;
        color: #2A3D5F;
        margin: 10px auto;
    }

    .badge-new {
        background: #4C8CFF;
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 14px;
    }

    .btn-hero-primary {
        background: #0B3BFF;
        border: none;
        padding: 14px 30px;
        color: #fff;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        margin-right: 10px;
    }

    .btn-hero-secondary {
        background: #CADDFF;
        border: none;
        padding: 14px 30px;
        color: #0A1A33;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
    }
</style>

<div class="hero-section">
    <span class="badge-new">New — Web Karakterisasi Antena telah hadir!</span>

    <h1 class="hero-title">Karakterisasi & Analisis Antena</h1>

    <p class="hero-subtitle">
        Platform interaktif untuk memahami performa antena melalui data frekuensi,
        gain, dan pola radiasi. Analisis hasil pengukuran antena dengan tampilan
        visual yang akurat dan menarik.
    </p>

    <div class="mt-4">
        <a href="/kalkulator" class="btn-hero-primary">Buka Kalkulator Antena</a>
        <a href="/measurements" class="btn-hero-secondary">Lihat Grafik Data</a>
    </div>
</div>
@endsection
