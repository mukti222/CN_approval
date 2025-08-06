<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>FORM Usulan Pencairan CN (UPCN)</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #eaf4fb;
        }
        .card {
            border-radius: 16px;
        }
        .form-label {
            font-weight: 500;
        }
        .form-section-title {
            font-weight: 700;
            color: #2563eb;
        }
        .form-floating > .form-control, 
        .form-floating > .form-select {
            min-height: 48px;
        }
        .form-floating > label {
            color: #6c757d;
        }
        .form-control:disabled, .form-control[readonly] {
            background-color: #f3f4f6;
        }
    </style>
</head>
<body>
    <div class="container py-4" style="max-width:2000px !important;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="form-section-title mb-4">FORM Budget Rayon</h5>
                <form method="GET">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" name="rayon" id="Rayon" onchange="this.form.submit()">
                                    <option value="" selected disabled>Pilih Rayon</option>
                                    @foreach($rayonList as $rayon)
                                        <option value="{{ $rayon }}" {{ $selectedRayon == $rayon ? 'selected' : '' }}>{{ $rayon }}</option>
                                    @endforeach
                                </select>
                                <label for="Rayon">Rayon</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" name="tahun" id="tahun" onchange="this.form.submit()">
                                    <option value="" selected disabled>Pilih Tahun</option>
                                    @foreach($tahunList as $tahun)
                                        <option value="{{ $tahun }}" {{ $selectedTahun == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                                    @endforeach
                                </select>
                                <label for="tahun">Tahun</label>
                            </div>
                        </div>
                    </div>

                    {{-- ==================================== TABLE 1 =========================================================== --}}

                    {{-- ================================== TABLE 1 =========================================================== --}}

                    {{--===================================== table 2 --}}
                    <style>
                        .custom-table-container {
                            background: #d3e4fa;
                            border-radius: 18px;
                            padding: 24px;
                            margin-top: 32px;
                            zoom: 80%;
                        }
                        .custom-table {
                            width: 100%;
                            border-collapse: separate;
                            border-spacing: 0;
                            background: #fff;
                            border-radius: 14px;
                            overflow: hidden;
                            box-shadow: 0 2px 8px rgba(44, 62, 80, 0.04);
                        }
                        .custom-table th {
                            background: #6c7ee1;
                            color: #fff;
                            font-weight: 600;
                            padding: 14px 8px;
                            text-align: center;
                            font-size: 1.1rem;
                        }
                        .custom-table tr {
                            border-bottom: 1px solid #f3f3f3;
                        }
                        .custom-table td {
                            padding: 12px 8px;
                            color: #444;
                            font-size: 1.05rem;
                            font-weight: 400;
                            background: #fff;
                            text-align: center;
                        }
                        .custom-table tr:last-child td {
                            border-bottom: none;
                        }
                    </style>

                    <div class="custom-table-container" style="overflow-x: auto;">
                        @if($selectedRayon && $selectedTahun)
                            <div style="text-align: left; color: black; font-weight: bold; border-radius: 8px 8px 0 0; padding: 8px 16px 8px 0; margin-left: 0;">
                                BRANDED
                            </div>
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th style="min-width: 40px;">No</th>
                                        <th style="min-width: 150px;">LOB</th>
                                        <th style="min-width: 100px;">Jan</th>
                                        <th style="min-width: 100px;">Feb</th>
                                        <th style="min-width: 100px;">Mar</th>
                                        <th style="min-width: 100px;">Apr</th>
                                        <th style="min-width: 100px;">May</th>
                                        <th style="min-width: 100px;">Jun</th>
                                        <th style="min-width: 100px;">Jul</th>
                                        <th style="min-width: 100px;">Aug</th>
                                        <th style="min-width: 100px;">Sep</th>
                                        <th style="min-width: 100px;">Oct</th>
                                        <th style="min-width: 100px;">Nov</th>
                                        <th style="min-width: 100px;">Dec</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $lobList = ['ANAKONDA','BANTENG','CENDRAWASIH','RAJAWALI','SERIGALA'];
                                        $bulanList = [1,2,3,4,5,6,7,8,9,10,11,12];
                                        $namaBulan = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                                    @endphp
                                    @foreach($lobList as $i => $lob)
                                        <tr>
                                            <td>{{ $i+1 }}</td>
                                            <td style="text-align: left;">{{ $lob }}</td>
                                            @foreach($bulanList as $bulan)
                                                @php
                                                    $readonly = '';
                                                    if ($selectedTahun < $currentYear) {
                                                        $readonly = 'readonly';
                                                    } elseif ($selectedTahun == $currentYear && $bulan < $currentMonth) {
                                                        $readonly = 'readonly';
                                                    }
                                                @endphp
                                                <td>
                                                    <input type="text" class="form-control"
                                                        value="{{ $budgetrayon[$lob][$bulan] ?? 0 }}"
                                                        data-lob="{{ $lob }}"
                                                        data-bulan="{{ $bulan }}"
                                                        data-tahun="{{ $selectedTahun }}"
                                                        data-rayon="{{ $selectedRayon }}"
                                                        oninput="updateBudgetRayon(this)"
                                                        {{ $readonly }}>
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div style="margin-top:30px; text-align: left; color: black; font-weight: bold; border-radius: 8px 8px 0 0; padding: 8px 16px 8px 0; margin-left: 0;">
                                COMODITY
                            </div>
                            {{-- TABLE GVET, DIFILTER : 'GVET' --}}
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th style="min-width: 40px;">No</th>
                                        <th style="min-width: 150px;">LOB</th>
                                        <th style="min-width: 100px;">Jan</th>
                                        <th style="min-width: 100px;">Feb</th>
                                        <th style="min-width: 100px;">Mar</th>
                                        <th style="min-width: 100px;">Apr</th>
                                        <th style="min-width: 100px;">May</th>
                                        <th style="min-width: 100px;">Jun</th>
                                        <th style="min-width: 100px;">Jul</th>
                                        <th style="min-width: 100px;">Aug</th>
                                        <th style="min-width: 100px;">Sep</th>
                                        <th style="min-width: 100px;">Oct</th>
                                        <th style="min-width: 100px;">Nov</th>
                                        <th style="min-width: 100px;">Dec</th>
                                    </tr>
                                </thead>
                                {{-- <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td style="text-align: left;">GVET</td>
                                        @foreach($bulanList as $bulan)
                                            @php
                                                $readonly = '';
                                                if ($selectedTahun < $currentYear) {
                                                    $readonly = 'readonly';
                                                } elseif ($selectedTahun == $currentYear && $bulan < $currentMonth) {
                                                    $readonly = 'readonly';
                                                }
                                            @endphp
                                            <td>
                                                <input type="number" min="0" class="form-control"
                                                    name="budget[GVET][{{ $bulan }}]"
                                                    value="{{ $gvet[$bulan] ?? 0 }}"
                                                    {{ $readonly }}>
                                            </td>
                                        @endforeach
                                    </tr>
                                </tbody> --}}
                                <tbody>
                                    @php
                                        $lobList = ['GVET'];
                                        $bulanList = [1,2,3,4,5,6,7,8,9,10,11,12];
                                        $namaBulan = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                                    @endphp
                                    @foreach($lobList as $i => $lob)
                                        <tr>
                                            <td>{{ $i+1 }}</td>
                                            <td style="text-align: left;">{{ $lob }}</td>
                                            @foreach($bulanList as $bulan)
                                                @php
                                                    $readonly = '';
                                                    if ($selectedTahun < $currentYear) {
                                                        $readonly = 'readonly';
                                                    } elseif ($selectedTahun == $currentYear && $bulan < $currentMonth) {
                                                        $readonly = 'readonly';
                                                    }
                                                @endphp
                                                <td>
                                                    <input type="text" class="form-control"
                                                        value="{{ $budgetrayon[$lob][$bulan] ?? 0 }}"
                                                        data-lob="{{ $lob }}"
                                                        data-bulan="{{ $bulan }}"
                                                        data-tahun="{{ $selectedTahun }}"
                                                        data-rayon="{{ $selectedRayon }}"
                                                        oninput="updateBudgetRayon(this)"
                                                        {{ $readonly }}>
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                    {{-- ===================================table 2 --}}

                    <!-- Tombol submit (opsional) -->
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn px-4" style="background-color: #6c7ee1; border-radius: 10px; color: #fff; border: none;">Simpan</button>
                    </div> 
                </form>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS (opsional, untuk komponen interaktif) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateBudgetRayon(input) {
            // Cek readonly, jangan kirim jika readonly
            if (input.readOnly) return;

            const value = input.value;
            const lob = input.dataset.lob;
            const bulan = input.dataset.bulan;
            const tahun = input.dataset.tahun;
            const rayon = input.dataset.rayon;

            fetch("{{ route('budgetrayon.update') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    lob: lob,
                    bulan: bulan,
                    tahun: tahun,
                    rayon: rayon,
                    value: value
                })
            })
            .then(res => res.json())
            .then(data => {
                // Optional: tampilkan notifikasi sukses/gagal
                // alert(data.message);
            });
        }
    </script>
    <div id="successModal" style="
    display:none; position:fixed; left:0; top:0; width:100vw; height:100vh;
    background:rgba(0,0,0,0.2); z-index:9999; align-items:center; justify-content:center;">
    <div style="
        background:#fff; padding:32px 40px; border-radius:16px; box-shadow:0 8px 32px rgba(0,0,0,0.15);
        text-align:center; min-width:260px; font-size:1.2rem;">
        <div style="font-size:2.5rem; color:#4ade80; margin-bottom:12px;">&#10003;</div>
        <div style="font-weight:600; margin-bottom:8px;">Berhasil diinput</div>
        <button onclick="closeModal()" style="
            margin-top:12px; padding:6px 24px; border:none; border-radius:6px; background:#4ade80; color:#fff; font-weight:500; font-size:1rem; cursor:pointer;">
            Tutup
        </button>
    </div>
</div>
</body>
</html>