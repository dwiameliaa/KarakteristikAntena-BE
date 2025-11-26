@extends('layouts.app')

@section('content')

{{-- CDN --}}
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<script src="https://cdn.plot.ly/plotly-2.20.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjs/11.11.0/math.min.js"></script>

<style>
    .dark-bg { background: #0a0f1a; color: white; }
    .light-bg { background: white; color: #222; }
</style>

<div id="grafik-wrapper" class="min-h-screen py-5">

    <h2 class="text-center mb-4 fw-bold text-primary">Pola Radiasi Antena (2D & 3D)</h2>

    {{-- Upload UI --}}
    <div class="d-flex justify-content-center mb-4">
        <label for="fileInput"
            class="btn btn-primary px-4 rounded-start">
            Pilih File
        </label>

        <div id="fileNameBox"
            class="px-4 py-2 rounded-end bg-dark text-light">
            No file chosen
        </div>

        <input id="fileInput" type="file" accept=".xlsx,.xls" class="d-none" />
    </div>

    {{-- Grafik --}}
    <div class="container">
        <div id="grafikContainer" class="row d-none">

            <div class="col-md-6 mb-3">
                <div class="p-3 rounded shadow" id="card2d">
                    <canvas id="polarChart"></canvas>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="p-3 rounded shadow" id="card3d">
                    <div id="plot3d" style="height:420px;"></div>
                </div>
            </div>

        </div>

        <p id="noDataText" class="text-center text-secondary mt-4">
            Upload file Excel untuk menampilkan grafik...
        </p>
    </div>

</div>

<script>
let polarData = null;
let isDark = window.matchMedia("(prefers-color-scheme: dark)").matches;

/* ============================
   1) HANDLE FILE UPLOAD
============================ */
document.getElementById("fileInput").addEventListener("change", function () {
    const file = this.files[0];
    if (!file) return;

    document.getElementById("fileNameBox").innerText = file.name;

    const reader = new FileReader();
    reader.onload = (e) => {
        const workbook = XLSX.read(new Uint8Array(e.target.result), { type: "array" });
        const sheet = workbook.Sheets[workbook.SheetNames[0]];
        const jsonData = XLSX.utils.sheet_to_json(sheet, { defval: null });
        processExcel(jsonData);
    };
    reader.readAsArrayBuffer(file);
});

/* ============================
   2) PROCESS EXCEL
============================ */

function processExcel(rows) {
    if (!rows || rows.length === 0) return;

    const row0 = rows[0];

    const sudutKey = Object.keys(row0).find(k => k.toLowerCase().includes("sudut"));
    const gainKey  = Object.keys(row0).find(k =>
        k.toLowerCase().includes("gain") ||
        k.toLowerCase().includes("intensitas")
    );

    if (!sudutKey || !gainKey) {
        alert("Excel tidak memiliki kolom Sudut/Gain!");
        return;
    }

    const sudut = rows.map(r => Number(r[sudutKey]));
    const gain = rows.map(r => Number(r[gainKey]));

    const minGain = Math.min(...gain);
    const gainNorm = gain.map(v => v - minGain);

    polarData = { sudut, gainNorm };

    document.getElementById("grafikContainer").classList.remove("d-none");
    document.getElementById("noDataText").classList.add("d-none");

    renderPolar2D();
    renderPlot3D();

    /* =====================
       SIMPAN KE DATABASE
    ===================== */
    fetch("{{ route('measurements.store') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            filename: document.getElementById("fileInput").files[0].name,
            sudut: sudut,
            gain: gainNorm
        })
    })
    .then(res => res.json())
    .then(data => {
        console.log("Berhasil disimpan:", data);
    })
    .catch(err => console.error("Error:", err));
}


/* ============================
   3) PLOT CHART.JS – 2D
============================ */
function renderPolar2D() {
    const ctx = document.getElementById("polarChart");

    new Chart(ctx, {
        type: "radar",
        data: {
            labels: polarData.sudut.map(v => v + "°"),
            datasets: [{
                label: "Gain (Relatif)",
                data: polarData.gainNorm,
                borderColor: "#3B82F6",
                backgroundColor: "rgba(59,130,246,0.3)",
                borderWidth: 2,
                pointBackgroundColor: "#fff",
                fill: true
            }]
        },
        options: {
            scales: { r: { beginAtZero: true } },
            plugins: {
                legend: { display: false },
                title: { display: true, text: "Pola Radiasi 2D" }
            }
        }
    });
}

/* ============================
   4) PLOT PLOTLY – 3D
============================ */
function renderPlot3D() {
    const theta = polarData.sudut.map(s => (s * Math.PI) / 180);
    const gain = polarData.gainNorm;

    const phiSteps = 60;
    const phi = [...Array(phiSteps)].map((_, i) => i * 2 * Math.PI / phiSteps);

    const X = [], Y = [], Z = [];

    phi.forEach(p => {
        const xRow = [], yRow = [], zRow = [];

        gain.forEach((r, i) => {
            const rLin = 1 + r / 30;
            xRow.push(rLin * Math.sin(theta[i]) * Math.cos(p));
            yRow.push(rLin * Math.sin(theta[i]) * Math.sin(p));
            zRow.push(rLin * Math.cos(theta[i]));
        });

        X.push(xRow);
        Y.push(yRow);
        Z.push(zRow);
    });

    Plotly.newPlot("plot3d", [{
        type: "surface",
        x: X, y: Y, z: Z,
        colorscale: "Jet",
        opacity: 0.95
    }], {
        title: "Pola Radiasi 3D",
        margin: { t: 40, l: 0, r: 0, b: 0 },
    });
}

</script>

@endsection
