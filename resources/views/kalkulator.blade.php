@extends('layouts.app')

@section('content')

<!-- ======================================= -->
<!-- STYLE -->
<!-- ======================================= -->
<style>
    .input-box {
        width: 100%;
        padding: 8px 10px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        background: #f9fafb;
        margin-bottom: 8px;
    }
    .input-box:focus {
        outline: none;
        border-color: #4c8cff;
        box-shadow: 0 0 4px rgba(76,140,255,0.5);
    }

    .btn-primary {
        background: #4C8CFF;
        color: white !important;
        padding: 10px;
        border-radius: 12px;
        font-weight: 700;
        border: none;
        width: 100%;
    }

    .result-box {
        margin-top: 12px;
        padding: 12px;
        background: rgba(255,255,255,0.1);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .calc-card {
        border-radius: 20px;
        padding: 20px;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.2);
        color: white;
    }
</style>

<!-- ======================================= -->
<!-- MAIN SECTION -->
<!-- ======================================= -->
<section id="kalkulator"
    class="min-h-screen py-10
           bg-gradient-to-br from-[#0f172a] via-[#1e3a8a] to-[#3b82f6]
           text-white transition-all duration-300">

    <div class="mx-auto max-w-[1200px] px-6">

        <h1 class="text-3xl font-extrabold text-center mb-10 py-4">
            Kalkulator Karakterisasi Antena
        </h1>

        <!-- GRID -->
        <div class="grid gap-6 lg:grid-cols-3 md:grid-cols-2">

            <!-- ======================================================== -->
            <!-- 1. IMPEDANSI INPUT -->
            <!-- ======================================================== -->
            <div class="calc-card">
                <h2 class="font-semibold mb-3 text-blue-200">Menghitung Impedansi Input</h2>

                @php
                    $fields = [
                        'Z0' => 'Z₀ (Ω)',
                        'ZL_real' => 'Zᴸ (real)',
                        'ZL_imag' => '+ j',
                        'er' => 'εᵣ',
                        'f' => 'Frekuensi (GHz)',
                        'panjang' => 'Panjang (m)',
                    ];
                @endphp

                @foreach ($fields as $name => $label)
                    <label class="block">{{ $label }}</label>
                    <input id="imp_{{ $name }}" class="input-box">
                @endforeach

                <button onclick="hitungImpedansi()" class="btn-primary mt-3">
                    HITUNG
                </button>

                <div class="result-box">
                    Zᵢₙ:
                    <strong id="hasil_imp_real"></strong> + j
                    <strong id="hasil_imp_imag"></strong>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- 2. IMPEDANSI PARALEL -->
            <!-- ======================================================== -->
            <div class="calc-card">
                <h2 class="font-semibold mb-3 text-blue-200">Impedansi Paralel</h2>

                <label>Z₁ (real)</label>
                <input id="Z1_real" class="input-box">
                <label>+ j</label>
                <input id="Z1_imag" class="input-box">

                <label>Z₂ (real)</label>
                <input id="Z2_real" class="input-box">
                <label>+ j</label>
                <input id="Z2_imag" class="input-box">

                <button onclick="hitungParalel()" class="btn-primary mt-3">
                    HITUNG
                </button>

                <div class="result-box">
                    Zₜ:
                    <strong id="hasil_par_real"></strong> + j
                    <strong id="hasil_par_imag"></strong>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- 3. REFLEKSI -->
            <!-- ======================================================== -->
            <div class="calc-card">
                <h2 class="font-semibold mb-3 text-blue-200">
                    Koefisien Refleksi, VSWR & RL
                </h2>

                <label>Z₀</label>
                <input id="ref_Z0" class="input-box">

                <label>Zᴸ (real)</label>
                <input id="ref_ZL_real" class="input-box">

                <label>Zᴸ (imag)</label>
                <input id="ref_ZL_imag" class="input-box">

                <button onclick="hitungRefleksi()" class="btn-primary mt-3">
                    HITUNG
                </button>

                <div class="result-box">
                    Γ: <strong id="gamma"></strong><br>
                    VSWR: <strong id="vswr"></strong><br>
                    RL: <strong id="rl"></strong>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- 4. PATCH ANTENA -->
            <!-- ======================================================== -->
            <div class="calc-card">
                <h2 class="font-semibold mb-3 text-blue-200">Patch Rectangular</h2>

                <label>Frekuensi (GHz)</label>
                <input id="patch_freq" class="input-box">

                <label>εᵣ</label>
                <input id="patch_er" class="input-box">

                <label>Tinggi (m)</label>
                <input id="patch_h" class="input-box">

                <button onclick="hitungPatch()" class="btn-primary mt-3">HITUNG</button>

                <div class="result-box">
                    Lebar: <strong id="patch_w"></strong><br>
                    Panjang: <strong id="patch_l"></strong>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- 5. BANDWIDTH -->
            <!-- ======================================================== -->
            <div class="calc-card">
                <h2 class="font-semibold mb-3 text-blue-200">Bandwidth</h2>

                <label>fᵤ (Hz)</label>
                <input id="bw_fu" class="input-box">

                <label>f꜀ (Hz)</label>
                <input id="bw_fc" class="input-box">

                <label>fᵢ (Hz)</label>
                <input id="bw_fi" class="input-box">

                <button onclick="hitungBandwidth()" class="btn-primary mt-3">HITUNG</button>

                <div class="result-box">
                    BW %: <strong id="bw_hasil"></strong>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ======================================= -->
<!-- SCRIPTS -->
<!-- ======================================= -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
/* Helper */
function num(v, fb = 0) {
    if (v === "" || v === null) return fb;
    v = String(v).replace(",", ".");
    const n = parseFloat(v);
    return isFinite(n) ? n : fb;
}

/* =======================================================
   AUTO SAVE FUNCTION → MENGIRIM KE BACKEND LARAVEL
======================================================= */
function saveHistory(type, input_data, output_data) {
    axios.post("/kalkulator/save", {
        type: type,
        input_data: input_data,
        output_data: output_data
    }).catch(err => console.error("Gagal menyimpan riwayat:", err));
}

/* =======================================================
   1. IMPEDANSI INPUT
======================================================= */
function hitungImpedansi() {
    const Z  = num(imp_Z0.value, 50);
    const ZR = num(imp_ZL_real.value, 50);
    const ZI = num(imp_ZL_imag.value, 0);
    const Er = num(imp_er.value, 1);
    const f0 = num(imp_f.value, 2.4) * 1e9;
    let pj  = num(imp_panjang.value, 0.04);

    if (pj > 1) pj = pj / 100;

    const lmdg = 3e8 / (Math.sqrt(Er) * f0);
    const sd = Math.tan(lmdg * pj);
    const ZL = Math.sqrt(ZR**2 + ZI**2);
    const denom = Z**2 + (ZL**2) * (sd**2);

    const Zir = ((Z**2) * ZL + (Z**2) * ZL * sd**2) / denom;
    const Zii = ((Z**3) * sd - Z * ZL**2 * sd) / denom;

    hasil_imp_real.innerText = Zir.toFixed(10);
    hasil_imp_imag.innerText = Zii.toFixed(10);

    saveHistory("Impedansi Input",
        { Z0: Z, ZL_real: ZR, ZL_imag: ZI, er: Er, f: f0, panjang: pj },
        { real: Zir, imag: Zii }
    );
}

/* =======================================================
   2. IMPEDANSI PARALEL
======================================================= */
function hitungParalel() {
    const Z1r = num(Z1_real.value);
    const Z1i = num(Z1_imag.value);
    const Z2r = num(Z2_real.value);
    const Z2i = num(Z2_imag.value);

    const Z1 = math.complex(Z1r, Z1i);
    const Z2 = math.complex(Z2r, Z2i);

    const sum = math.add(Z1, Z2);
    const Zt = math.divide(math.multiply(Z1, Z2), sum);

    const R = math.re(Zt).toFixed(6);
    const I = math.im(Zt).toFixed(6);

    hasil_par_real.innerText = R;
    hasil_par_imag.innerText = I;

    saveHistory(
        "Impedansi Paralel",
        { Z1_real: Z1r, Z1_imag: Z1i, Z2_real: Z2r, Z2_imag: Z2i },
        { real: R, imag: I }
    );
}

/* =======================================================
   3. KOEFISIEN REFLEKSI
======================================================= */
function hitungRefleksi() {
    const Z0 = num(ref_Z0.value, 50);
    const ZLR = num(ref_ZL_real.value, 0);
    const ZLI = num(ref_ZL_imag.value, 0);

    const penyebut = (ZLR + Z0)**2 + ZLI**2;

    const Real = (ZLR**2 + ZLI**2 - Z0**2) / penyebut;
    const Imj = ZLI * ((ZLR + Z0) - (ZLR - Z0)) / penyebut;

    const gama = Math.sqrt(Real**2 + Imj**2);
    const VSWR = (1 + gama) / (1 - gama);
    const RL = 20 * Math.log(gama);

    gamma.innerText = gama.toFixed(9);
    vswr.innerText = isFinite(VSWR) ? VSWR.toFixed(6) : "Inf";
    rl.innerText = RL.toFixed(6);

    saveHistory(
        "Refleksi",
        { Z0: Z0, ZL_real: ZLR, ZL_imag: ZLI },
        { gamma: gama, vswr: VSWR, rl: RL }
    );
}

/* =======================================================
   4. PATCH ANTENA
======================================================= */
function hitungPatch() {
    const fGhz = num(patch_freq.value);
    const Er   = num(patch_er.value);
    const h    = num(patch_h.value);

    if (fGhz <= 0 || Er <= 0 || h <= 0) return;

    const fr = fGhz * 1e9;
    const c  = 3e8;

    const lamdag = c / (Math.sqrt(Er) * fr);
    const w = (lamdag / 2) / Math.sqrt((Er+1)/2);

    const EFF = ((Er+1)/2) + (((Er-1)/2) * (1 / Math.sqrt(1 + 12*(h/w))));

    const DTL = 0.412 *
        ((EFF+0.3)/(EFF-0.258)) *
        (((w/h)+0.264)/((w/h)+0.8));

    const l = (c / (2 * fr * Math.sqrt(EFF))) - 2*DTL;

    patch_w.innerText = w.toFixed(9);
    patch_l.innerText = l.toFixed(9);

    saveHistory(
        "Patch Rectangular",
        { freq: fGhz, er: Er, h: h },
        { w: w, l: l }
    );
}

/* =======================================================
   5. BANDWIDTH
======================================================= */
function hitungBandwidth() {
    const fu = num(bw_fu.value);
    const fc = num(bw_fc.value);
    const fi = num(bw_fi.value);

    const percent = ((fu - fi) / fc) * 100;
    bw_hasil.innerText = percent.toFixed(4);

    saveHistory(
        "Bandwidth",
        { fu, fc, fi },
        { bw: percent }
    );
}
</script>

@endsection
