@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="mb-4 text-center">Upload Data Excel Pola Radiasi</h2>

    <div class="card p-4" style="max-width:600px; margin:0 auto;">
        <form action="{{ route('measurements.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label class="form-label">Pilih File Excel (.xlsx)</label>
            <input type="file" name="file" class="form-control mb-3" required>

            <button class="btn btn-primary w-100">Upload & Tampilkan Grafik</button>
        </form>
    </div>

</div>

@endsection
