<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karakterisasi Antena</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- GOOGLE FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(180deg, #E9EEF4 0%, #0A1A33 100%) fixed !important;
            background-size: cover;
            background-attachment: fixed;
            color: #EAF3FF;
            padding-top: 80px;
        }

        .navbar-custom {
            background: #071628;
            padding: 15px;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 20px;
            color: #ffffff !important;
        }

        .nav-link {
            color: #C1D6FF !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #ffffff !important;
        }

        .btn-primary-custom {
            background: #4C8CFF;
            border: none;
            border-radius: 12px;
            padding: 8px 18px;
            color: white;
            font-weight: 600;
        }

        .btn-login {
            background: transparent;
            border: 1px solid #4C8CFF;
            border-radius: 12px;
            padding: 8px 18px;
            color: #4C8CFF;
        }
    </style>

    @yield('header')
</head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjs/11.8.0/math.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        @if(session('success'))
            Swal.fire({
                icon: "success",
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 1800
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: "error",
                title: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif
});
</script>

<body>

    {{-- ================= NAVBAR ================ --}}
    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">📡 Karakterisasi Antena</a>

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/kalkulator">Kalkulator</a></li>
                    <li class="nav-item"><a class="nav-link" href="/tentang">Tentang</a></li>
                    @if(Auth::check())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('calc.history') }}">Riwayat</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="/measurements">Grafik</a></li>

                        {{-- LOGOUT PAKAI POST (FIXED) --}}
                        <li class="nav-item ms-3">
                            <form method="POST" action="/logout">
                                @csrf
                                <button class="btn-login" style="border:none;cursor:pointer;">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-3">
                            <a class="btn-login" href="/login">Masuk</a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="btn-primary-custom" href="/register">Daftar</a>
                        </li>
                    @endif
                </ul>

            </div>
        </div>
    </nav>

    {{-- ================= MAIN CONTENT ================ --}}
    <main>
        @yield('content')
    </main>

    {{-- BOOTSTRAP --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        axios.defaults.headers.common['X-CSRF-TOKEN'] =
            document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    </script>

</body>

</html>
