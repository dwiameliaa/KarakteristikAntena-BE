@extends('layouts.app')

@section('content')

<style>
    .about-container {
        padding: 120px 80px 20px;
        text-align: center;
    }
    .about-title {
        font-size: 40px;
        font-weight: 800;
        color: #0A1A33;
    }
    .about-sub {
        max-width: 700px;
        margin: 0 auto;
        color: #3D557A;
        font-size: 18px;
    }
    .about-card {
        background: #0F2545;
        color: #EAF3FF;
        padding: 30px;
        border-radius: 18px;
        margin-top: 40px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.25);
    }
    .about-card h4 {
        font-weight: 700;
    }
</style>

<div class="about-container">

    <h1 class="about-title">Tentang Aplikasi Karakterisasi Antena</h1>

    <p class="about-sub mt-3">
        Aplikasi ini dirancang untuk membantu proses analisis dan visualisasi
        performa antena melalui data frekuensi, gain, dan pola radiasi.
        Sistem ini menyediakan grafik interaktif dalam bentuk 2D dan 3D
        sehingga mempermudah pengguna dalam memahami karakteristik antena.
    </p>

    <div class="container">
        <div class="about-card">
            <h4>Apa yang Bisa Dilakukan Aplikasi Ini?</h4>

            <ul class="text-start mt-3" style="line-height: 1.9;">
                <li>📡 Menampilkan grafik pola radiasi antena (2D & 3D)</li>
                <li>📊 Mengolah data dari file Excel secara otomatis</li>
                <li>🔍 Mempermudah analisis gain dan arah radiasi</li>
                <li>🔧 Menyediakan kalkulator antena untuk perhitungan cepat</li>
                <li>💾 Menyimpan dan menampilkan riwayat analisis</li>
            </ul>

            <h4 class="mt-4">Tujuan Pengembangan</h4>
            <p class="mt-2">
                Aplikasi ini dikembangkan sebagai tools pendukung
                untuk mahasiswa, peneliti, dan praktisi dalam bidang telekomunikasi.
                Dengan tampilan modern dan mudah dipahami, pengolahan data antena
                menjadi lebih efektif dan efisien.
            </p>
        </div>
    </div>
</div>