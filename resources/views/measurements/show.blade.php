@extends('layouts.app')

@section('content')

<script src="https://cdn.plot.ly/plotly-2.20.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container py-4">

    {{-- JUDUL BERDASARKAN NAMA FILE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Pola Radiasi: {{ $measurement->filename }}</h2>

        {{-- TOMBOL KEMBALI --}}
        <a href="{{ route('calc.history') }}" class="btn btn-secondary">
            ← Kembali ke Riwayat
        </a>
    </div>

    <div id="loading" class="text-center text-secondary">
        Memuat data grafik...
    </div>

    <div id="grafikWrapper" class="row d-none">

        {{-- 2D --}}
        <div class="col-md-6 mb-4">
            <div class="p-3 rounded shadow">
                <canvas id="radarChart"></canvas>
            </div>
        </div>

        {{-- 3D --}}
        <div class="col-md-6 mb-4">
            <div class="p-3 rounded shadow">
                <div id="plot3d" style="height:450px;"></div>
            </div>
        </div>

    </div>

</div>

<script>
let polarData = null;
let radarInstance = null;

// =======================
//  FETCH DATA API
// =======================
fetch("{{ route('measurements.api', $measurement->id) }}")
    .then(res => res.json())
    .then(data => {
        console.log("DATA API:", data);

        // Pastikan gain jadi array (kalau masih string dari PHP)
        if (typeof data.gain === "string") {
            data.gain = JSON.parse(data.gain);
        }

        polarData = data;

        document.getElementById("loading").classList.add("d-none");
        document.getElementById("grafikWrapper").classList.remove("d-none");

        renderRadar();
        render3D();
    })
    .catch(err => {
        console.error(err);
        alert("Gagal memuat data grafik.");
    });


// ======================
//  RENDER RADAR (2D)
// ======================
function renderRadar() {

    if (radarInstance) radarInstance.destroy();

    const ctx = document.getElementById("radarChart");

    radarInstance = new Chart(ctx, {
        type: "radar",
        data: {
            labels: polarData.sudut.map(a => a + "°"),
            datasets: [{
                label: "Gain (Relatif)",
                data: polarData.gain,
                borderColor: "#60A5FA", // biru muda
                backgroundColor: "rgba(96,165,250,0.25)",
                borderWidth: 2,
                pointBackgroundColor: "#fff",
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            scales: {
                r: {
                    beginAtZero: true,
                    grid: {
                        color: "rgba(0,0,0,0.1)"  // warna garis grid
                    },
                    angleLines: {
                        color: "rgba(0,0,0,0.1)"  // garis radial
                    },
                    pointLabels: {
                        color: "#000"               // warna label sudut
                    },
                    ticks: {
                        color: "#fff",             // angka di sumbu
                        backdropColor: "#000"
                    }
                }
            },
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Pola Radiasi 2D",
                    color: "#000"                // warna judul
                }
            }
        },
        plugins: [{
            // === BIKIN BACKGROUND CANVAS JADI HITAM ===
            id: "custom_bg",
            beforeDraw: (chart) => {
                const { ctx, width, height } = chart;
                ctx.save();
                ctx.fillStyle = "#fff";         // warna hitam
                ctx.fillRect(0, 0, width, height);
                ctx.restore();
            }
        }]
    });
}



// ======================
//  RENDER 3D (Plotly)
// ======================
function render3D() {
    const theta = polarData.sudut.map(s => s * Math.PI / 180);
    const gain = polarData.gain;

    const phiSteps = 60;
    const phi = [...Array(phiSteps)].map((_, i) => i * 2 * Math.PI / phiSteps);

    const X = [], Y = [], Z = [];

    phi.forEach(p => {
        let xRow = [], yRow = [], zRow = [];

        gain.forEach((g, i) => {
            const r = 1 + g / 30;
            xRow.push(r * Math.sin(theta[i]) * Math.cos(p));
            yRow.push(r * Math.sin(theta[i]) * Math.sin(p));
            zRow.push(r * Math.cos(theta[i]));
        });

        X.push(xRow);
        Y.push(yRow);
        Z.push(zRow);
    });

    Plotly.newPlot("plot3d", [{
        type: "surface",
        x: X,
        y: Y,
        z: Z,
        colorscale: "Jet",
        opacity: 0.95
    }], {
        title: "Pola Radiasi 3D",
        margin: { l: 0, r: 0, t: 50, b: 0 }
    });
}

</script>

@endsection
