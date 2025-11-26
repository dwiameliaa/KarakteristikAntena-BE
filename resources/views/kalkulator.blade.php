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
            box-shadow: 0 0 4px rgba(76, 140, 255, 0.5);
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
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .calc-card {
            border-radius: 20px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }
    </style>

    <!-- ======================================= -->
    <!-- MAIN SECTION -->
    <!-- ======================================= -->
    <section id="kalkulator" class="min-h-screen py-10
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

                <div class="calc-card">
                    <h2 class="font-semibold mb-3 text-blue-200">Impedansi Gap Strip Line</h2>

                    <label>Jarak Gap (m)</label>
                    <input id="gap_jarakGap" class="input-box">

                    <label>Lcg (m)</label>
                    <input id="gap_lcg" class="input-box">

                    <label>Lebar (w)</label>
                    <input id="gap_lebarW" class="input-box">

                    <label>Tinggi (h)</label>
                    <input id="gap_tinggiH" class="input-box">

                    <label>ε_eff (input)</label>
                    <input id="gap_eff" class="input-box">

                    <button onclick="hitungImpedansiGap()" class="btn-primary mt-3">
                        HITUNG
                    </button>

                    <div class="result-box">
                        Z₀: <strong id="gap_Z0"></strong>
                    </div>
                </div>


                <div class="calc-card">
                    <h2 class="font-semibold mb-3 text-blue-200">Impedansi Strip Line (Tebal Diabaikan)</h2>

                    <label>Lebar (W)</label>
                    <input id="st_w" class="input-box">

                    <label>Tinggi (h)</label>
                    <input id="st_h" class="input-box">

                    <label>εᵣ</label>
                    <input id="st_er" class="input-box">

                    <button onclick="hitungStripThin()" class="btn-primary mt-3">HITUNG</button>

                    <div class="result-box">
                        ε_eff: <strong id="st_eff"></strong><br>
                        Z₀: <strong id="st_Z0"></strong>
                    </div>
                </div>


                <div class="calc-card">
                    <h2 class="font-semibold mb-3 text-blue-200">Impedansi Strip Line (Tebal Diperhitungkan)</h2>

                    <label>Lebar (W)</label>
                    <input id="stt_w" class="input-box">

                    <label>Tinggi (h)</label>
                    <input id="stt_h" class="input-box">

                    <label>εᵣ</label>
                    <input id="stt_er" class="input-box">

                    <label>Tebal (t)</label>
                    <input id="stt_t" class="input-box">

                    <button onclick="hitungStripTebal()" class="btn-primary mt-3">HITUNG</button>

                    <div class="result-box">
                        ε_eff: <strong id="stt_eff"></strong><br>
                        Z₀: <strong id="stt_Z0"></strong>
                    </div>
                </div>


                <div class="calc-card">
                    <h2 class="font-semibold mb-3 text-blue-200">Microstrip BendZ</h2>

                    <label>Bendz (b)</label>
                    <input id="mb_b" class="input-box">

                    <label>Tinggi (h)</label>
                    <input id="mb_h" class="input-box">

                    <label>εᵣ</label>
                    <input id="mb_er" class="input-box">

                    <button onclick="hitungMicrobend()" class="btn-primary mt-3">HITUNG</button>

                    <div class="result-box">
                        ε_eff: <strong id="mb_eff"></strong><br>
                        Z₀: <strong id="mb_Z0"></strong>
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
            const Z = num(imp_Z0.value, 50);
            const ZR = num(imp_ZL_real.value, 50);
            const ZI = num(imp_ZL_imag.value, 0);
            const Er = num(imp_er.value, 1);
            const f0 = num(imp_f.value, 2.4) * 1e9;
            let pj = num(imp_panjang.value, 0.04);

            if (pj > 1) pj = pj / 100;

            const lmdg = 3e8 / (Math.sqrt(Er) * f0);
            const sd = Math.tan(lmdg * pj);
            const ZL = Math.sqrt(ZR ** 2 + ZI ** 2);
            const denom = Z ** 2 + (ZL ** 2) * (sd ** 2);

            const Zir = ((Z ** 2) * ZL + (Z ** 2) * ZL * sd ** 2) / denom;
            const Zii = ((Z ** 3) * sd - Z * ZL ** 2 * sd) / denom;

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

            const penyebut = (ZLR + Z0) ** 2 + ZLI ** 2;

            const Real = (ZLR ** 2 + ZLI ** 2 - Z0 ** 2) / penyebut;
            const Imj = ZLI * ((ZLR + Z0) - (ZLR - Z0)) / penyebut;

            const gama = Math.sqrt(Real ** 2 + Imj ** 2);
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
            const Er = num(patch_er.value);
            const h = num(patch_h.value);

            if (fGhz <= 0 || Er <= 0 || h <= 0) return;

            const fr = fGhz * 1e9;
            const c = 3e8;

            const lamdag = c / (Math.sqrt(Er) * fr);
            const w = (lamdag / 2) / Math.sqrt((Er + 1) / 2);

            const EFF = ((Er + 1) / 2) + (((Er - 1) / 2) * (1 / Math.sqrt(1 + 12 * (h / w))));

            const DTL = 0.412 *
                ((EFF + 0.3) / (EFF - 0.258)) *
                (((w / h) + 0.264) / ((w / h) + 0.8));

            const l = (c / (2 * fr * Math.sqrt(EFF))) - 2 * DTL;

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

        /* =======================================================
           6. IMPEDANSI GAP STRIP LINE
        ======================================================= */
        function hitungImpedansiGap() {
            const g = num(document.getElementById('gap_jarakGap').value, 0.002);
            const l = num(document.getElementById('gap_lcg').value, 0.03);
            const w = num(document.getElementById('gap_lebarW').value, 0.04);
            const h = num(document.getElementById('gap_tinggiH').value, 0.04);
            const eeff = num(document.getElementById('gap_eff').value, 1.12);
            let Zo = 0;

            const gOverW = g / w;
            const wOverH = w / h;

            // Parameter perantara sesuai kode sumber
            const p = wOverH * (0.619 * Math.log(wOverH) - 0.3853);
            const q = 4.26 - (1.453 * Math.log(wOverH));
            const r = 0.8675;
            const s = 2.043 * Math.pow(wOverH, 0.12);
            const T = 1.565 / Math.pow(wOverH, 0.16) - 1;
            const u = 1.97 - (0.03 / wOverH);

            let Ce = 0, Co = 0;

            // Perhitungan Ce
            if (gOverW >= 0.01 && gOverW < 0.3) {
                Ce = w * Math.pow(gOverW, r) * Math.exp(s);
            } else if (gOverW >= 0.3 && gOverW <= 1.5) {
                Ce = w * Math.pow(gOverW, T) * Math.exp(u);
            } else if (gOverW < 0.01) {
                // fallback jika g/w terlalu kecil
                Ce = w * Math.pow(0.01, r) * Math.exp(s);
            }

            // Perhitungan Co
            if (gOverW >= 0.01 && gOverW <= 0.3) {
                Co = w * Math.pow(gOverW, p) * Math.exp(q);
            } else if (gOverW > 0.3 && gOverW <= 1.5) {
                Co = w * Math.pow(0.3, p) * Math.exp(q); // stabilisasi
            }

            const C1 = Ce / 2;
            const C2 = (Co - C1) / 2;

            // Perhitungan Z0
            if (C1 + C2 === 0 || eeff <= 0 || l <= 0) {
                Zo = 0;
            } else {
                Zo = (l * Math.sqrt(eeff)) / (3e8 * (C1 + C2));
            }

            document.getElementById('gap_Z0').innerText =
                (Zo === 0) ? "Inf / Tak Terdefinisi" : Zo.toExponential(14);

            saveHistory(
                "Impedansi Gap Strip Line",
                { g, l, w, h, eeff },
                { Z0: Zo }
            );
        }


        /* =======================================================
           7. STRIPLINE (TEBAL DIABAIKAN)
        ======================================================= */
        function hitungStripThin() {
            const w = num(document.getElementById('st_w').value, 0.04);
            const h = num(document.getElementById('st_h').value, 0.02);
            const Er = num(document.getElementById('st_er').value, 4.2);

            if (h === 0 || Er <= 0) return;

            const PI = Math.PI;
            const a = w / h;
            const Z = Math.log((4 * a) + Math.sqrt(16 * Math.pow(1 / a, 2) + 2));
            const b = (Er - 1) / (Er + 1);
            const c = Math.log(PI / 2) + (1 / Er) * Math.log(4 / PI);
            const d = Math.pow(1 + 10 * (1 / a), -0.555);
            const m = a + Math.log(4) / PI;
            const n = (Math.log(Math.exp(1) * PI * PI / 16) / (2 * PI)) * ((Er - 1) / (Er * Er));
            const o = (Er + 1) / (2 * PI * Er);
            const p = Math.log(PI * Math.exp(1) / 2) + Math.log((w / (2 * h)) + 0.94);

            // Hitung EFF
            let EFF;
            if (a < 1.25) {
                EFF = ((Er + 1) / 2) * Math.pow(1 - (1 / Z) * b * c, -2);
            } else {
                EFF = ((Er + 1) / 2) + ((Er - 1) / 2) * d;
            }

            // Hitung Z0
            let Z0;
            if (a < 3.3) {
                Z0 = (119.9 / Math.sqrt(2 * (Er + 1))) * Z;
            } else {
                Z0 = (119.9 * PI) / (2 * Math.sqrt(Er)) * Math.pow(m + n + (o * p), -1);
            }

            document.getElementById('st_eff').innerText = EFF.toFixed(6);
            document.getElementById('st_Z0').innerText = Z0.toExponential(12);

            saveHistory(
                "Stripline (Tebal Diabaikan)",
                { w, h, Er },
                { eff: EFF, Z0: Z0 }
            );
        }


        /* =======================================================
           8. STRIPLINE (TEBAL DIPERHITUNGKAN)
        ======================================================= */
        function hitungStripTebal() {
            const w = num(document.getElementById('stt_w').value, 0.04);
            const h = num(document.getElementById('stt_h').value, 0.02);
            const Er = num(document.getElementById('stt_er').value, 4.2);
            const T = num(document.getElementById('stt_t').value, 0.005);

            if (h === 0 || Er <= 0) return;

            const PI = Math.PI;
            const a = w / h;
            const Z = 2 * Math.log((4 * a) + Math.sqrt(16 * Math.pow(1 / a, 2) + 2));
            const b = (Er - 1) / (Er + 1);
            const c = Math.log(PI / 2) + (1 / Er) * Math.log(4 / PI);
            const d = Math.pow(1 + 10 * (1 / a), -0.555);
            const k = (1.25 * T / (PI * h)) * (1 + Math.log(4 * PI * w / T));
            const l = (1.25 * T / (PI * h)) * (1 + Math.log(2 * h / T));

            // Pilih X berdasarkan kondisi a
            let X;
            if (a < 1.57) {
                X = a + k;
            } else {
                X = a + l;
            }

            // Hitung EFF
            let EFF;
            if (a < 1.3) {
                EFF = ((Er + 1) / 2) * Math.pow(1 - (1 / Z) * b * c, -2);
            } else {
                EFF = ((Er + 1) / 2) + ((Er - 1) / 2) * d;
            }

            // Hitung Z0
            let Z0;
            if (a < 1) {
                Z0 = (60 / Math.sqrt(EFF)) * Math.log(8 * (1 / X) + 0.25 * X);
            } else {
                Z0 = (120 * PI / Math.sqrt(EFF)) * Math.pow(X + 1.393 + 0.667 * (X + 1.444), -1);
            }

            document.getElementById('stt_eff').innerText = EFF.toFixed(6);
            document.getElementById('stt_Z0').innerText = Z0.toExponential(12);

            saveHistory(
                "Stripline (Tebal)",
                { w, h, Er, T },
                { eff: EFF, Z0: Z0 }
            );
        }


        /* =======================================================
           9. MICROSTRIP BENDZ
        ======================================================= */
        function hitungMicrobend() {
            const bz = num(document.getElementById('mb_b').value, 0.02);
            const h = num(document.getElementById('mb_h').value, 0.018);
            const er = num(document.getElementById('mb_er').value, 4.5);

            if (h === 0 || er <= 0) return;

            const PI = Math.PI;

            // Sesuai rumus di kode sumber kedua: w = bz / 0.57
            const w = bz / 0.57;
            const a = w / h;

            // Parameter perantara (sama dengan Stripline tipis, tetapi tujuannya berbeda)
            const Z = Math.log((4 * a) + Math.sqrt(16 * Math.pow(1 / a, 2) + 2));
            const b = (er - 1) / (er + 1);
            const c = Math.log(PI / 2) + (1 / er) * Math.log(4 / PI);
            const d = Math.pow(1 + 10 * (1 / a), -0.555);
            const m = a + Math.log(4) / PI;
            const n = (Math.log(Math.exp(1) * PI * PI / 16)) / (2 * PI) * ((er - 1) / (er * er));
            const o = (er + 1) / (2 * PI * er);
            const p = Math.log(PI * Math.exp(1) / 2) + Math.log((w / (2 * h)) + 0.94);

            // Hitung konstanta dielektrik efektif (ε_eff)
            let epsEff;
            if (a < 1.3) {
                epsEff = ((er + 1) / 2) * Math.pow(1 - (1 / Z) * b * c, -2);
            } else {
                epsEff = ((er + 1) / 2) + ((er - 1) / 2) * d;
            }

            // Hitung impedansi karakteristik Z0
            let Z0;
            if (a < 3.3) {
                Z0 = (119.9 / Math.sqrt(2 * (er + 1))) * Z;
            } else {
                Z0 = (119.9 * PI / (2 * Math.sqrt(er))) * Math.pow(m + n + (o * p), -1);
            }

            document.getElementById('mb_eff').innerText = epsEff.toFixed(6);
            document.getElementById('mb_Z0').innerText = Z0.toFixed(4);

            saveHistory(
                "Microstrip Bendz",
                { bz, h, er },
                { eff: epsEff, Z0: Z0 }
            );
        }
    </script>

@endsection
