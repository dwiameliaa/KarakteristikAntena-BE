@extends('layouts.app')

@section('content')

{{-- CDN --}}
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<script src="https://cdn.plot.ly/plotly-2.20.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjs/11.11.0/math.min.js"></script>

<style>
    .dark-card { background:#0F1A2F; color:white; }
    .light-card { background:#F1F5FF; color:#1E2A3A; }
</style>

<div class="container py-4">

    <h2 class="text-center fw-bold mb-4">Pola Radiasi Antena (2D & 3D)</h2>

    {{-- Input File --}}
    <div class="text-center mb-4">
        <input id="fileInput" type="file" accept=".xlsx,.xls"
            class="form-control w-50 mx-auto">
    </div>

    <div id="noDataText" class="text-center text-secondary">
        Unggah file Excel untuk memuat grafik...
    </div>

    <div id="grafikWrapper" class="row d-none">

        {{-- 2D CHART --}}
        <div class="col-md-6 mb-4">
            <div id="card2d" class="p-3 rounded shadow">
                <canvas id="radarChart"></canvas>
                <button id="download2D" class="btn btn-primary mt-3 w-100">Download Grafik 2D</button>
            </div>
        </div>

        {{-- 3D CHART --}}
        <div class="col-md-6 mb-4">
            <div id="card3d" class="p-3 rounded shadow">
                <div id="plot3d" style="height:450px;"></div>
                <button id="download3D" class="btn btn-primary mt-3 w-100">Download Grafik 3D</button>
            </div>
        </div>

    </div>

</div>

<script>
let polarData = null;
let radarInstance = null;

const isDark = window.matchMedia("(prefers-color-scheme: dark)").matches;

/* ===============================
   FILE UPLOAD
================================ */
document.getElementById("fileInput").addEventListener("change", function () {
    const file = this.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = (evt) => {
        const workbook = XLSX.read(new Uint8Array(evt.target.result), { type: "array" });
        const sheet = workbook.Sheets[workbook.SheetNames[0]];
        const json = XLSX.utils.sheet_to_json(sheet, { defval: null });
        processExcel(json);
    };
    reader.readAsArrayBuffer(file);
});


/* ===============================
   PROCESS EXCEL
================================ */
function processExcel(rows) {

    if (!rows || rows.length === 0) return;

    const keys = Object.keys(rows[0]);

    const sudutKey = keys.find(k => k.toLowerCase().includes("sudut"));
    const gainKey  = keys.find(k =>
        k.toLowerCase().includes("gain") ||
        k.toLowerCase().includes("intensitas")
    );

    if (!sudutKey || !gainKey) {
        alert("Kolom Sudut / Gain tidak ditemukan!");
        return;
    }

    const sudut = rows.map(r => Number(r[sudutKey]));
    const gain  = rows.map(r => Number(r[gainKey]));

    const minGain = Math.min(...gain);
    const gainNorm = gain.map(v => v - minGain);

    polarData = { sudut, gainNorm };

    document.getElementById("grafikWrapper").classList.remove("d-none");
    document.getElementById("noDataText").classList.add("d-none");

    renderRadar();
    render3D();
}


/* ===============================
   RENDER RADAR CHART (Chart.js)
================================ */
function renderRadar() {

    if (radarInstance) radarInstance.destroy();

    const ctx = document.getElementById("radarChart");

    radarInstance = new Chart(ctx, {
        type: "radar",
        data: {
            labels: polarData.sudut.map(a => a + "°"),
            datasets: [{
                label: "Gain (Relatif)",
                data: polarData.gainNorm,
                borderColor: "#4C8CFF",
                backgroundColor: "rgba(76,140,255,0.25)",
                borderWidth: 2,
                pointBackgroundColor: "#fff",
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            scales: {
                r: { beginAtZero: true }
            },
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Pola Radiasi 2D"
                }
            }
        }
    });

    document.getElementById("download2D").onclick = function () {
        const link = document.createElement("a");
        link.download = "pola_radiasi_2D.png";
        link.href = radarInstance.toBase64Image();
        link.click();
    };
}


/* ===============================
   RENDER 3D PLOT (Plotly)
================================ */
function render3D() {

    const theta = polarData.sudut.map(s => s * Math.PI / 180);
    const gain = polarData.gainNorm;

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
        x: X, y: Y, z: Z,
        colorscale: "Jet",
        opacity: 0.95
    }], {
        title: "Pola Radiasi 3D",
        margin: { l: 0, r: 0, t: 50, b: 0 }
    });

    document.getElementById("download3D").onclick = function () {
        Plotly.downloadImage("plot3d", {
            format: "png",
            filename: "pola_radiasi_3D",
            scale: 2
        });
    };
}

</script>

@endsection
