@extends('layouts.app')

@section('content')

    <section class="min-h-screen py-10 bg-gray-50 dark:bg-slate-900 text-gray-800 dark:text-gray-200">
        <div class="max-w-6xl mx-auto px-6">

            <h1 class="text-3xl font-extrabold text-center mb-10 text-blue-700 dark:text-blue-300">
                Riwayat Perhitungan
            </h1>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($history as $item)
                    @php
                        $input = $item->input_data;
                        $output = $item->output_data;
                    @endphp

                    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow border dark:border-slate-700">

                        <h2 class="text-lg font-bold text-blue-600 dark:text-blue-300">
                            {{ $item->type }}
                        </h2>

                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">
                            {{ $item->created_at->format('d M Y, H:i') }}
                        </p>

                        <div class="text-sm">
                            <strong>Input:</strong>
                            <ul class="ml-3 list-disc mb-2">
                                @foreach ($input as $key => $value)
                                    <li>{{ $key }}: {{ $value }}</li>
                                @endforeach
                            </ul>

                            <strong>Output:</strong>
                            <ul class="ml-3 list-disc">
                                @foreach ($output as $key => $value)
                                    <li>{{ $key }}: {{ $value }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('calc.destroy', $item->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold">
                                Hapus
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <h1 class="text-3xl font-extrabold text-center mb-10 text-blue-700 dark:text-blue-300">
                Riwayat Upload Grafik
            </h1>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($measurements as $m)
                    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow border dark:border-slate-700">

                        <h2 class="text-lg font-bold text-green-600 dark:text-green-300">
                            File: {{ $m->filename }}
                        </h2>

                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">
                            {{ $m->created_at->format('d M Y, H:i') }}
                        </p>

                        @php
                            $sudut = json_decode($m->sudut ?? '[]', true);
                            $total = is_array($sudut) ? count($sudut) : 0;
                        @endphp

                        <p class="text-sm mb-3">
                            <strong>Total Data:</strong> {{ $total }}
                        </p>

                        <div class="flex gap-2">

                            <!-- Tombol Lihat -->
                            <a href="{{ route('measurements.show', $m->id) }}"
                                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-semibold">
                                Lihat Grafik
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('measurements.destroy', $m->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection
