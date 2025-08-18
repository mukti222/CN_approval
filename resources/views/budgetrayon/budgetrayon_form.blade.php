{{-- <!DOCTYPE html>
<html lang="id"> --}}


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
        .custom-table-container {
            background: #d3e4fa;
            border-radius: 18px;
            padding: 24px;
            margin-top: 32px;
            zoom: 80%;
        }
        .custom-table {
            ZOOM: 85%;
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
        .readonly-input, .form-control[readonly] {
            background-color: #f3f4f6 !important;
        }
    </style>
    <style>
      .modal-success {
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        animation: modalFadeIn 0.3s ease-out;
      }
      
      .modal-content {
        background: white;
        border-radius: 20px;
        padding: 32px;
        text-align: center;
        min-width: 320px;
        max-width: 400px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        position: relative;
        animation: modalSlideIn 0.4s ease-out;
        border: 1px solid rgba(255, 255, 255, 0.2);
      }
      
      .modal-icon {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        animation: iconBounce 0.6s ease-out 0.2s both;
      }
      
      .modal-title {
        font-size: 24px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 8px 0;
        animation: textSlideUp 0.5s ease-out 0.3s both;
      }
      
      .modal-message {
        font-size: 16px;
        color: #6b7280;
        margin: 0;
        line-height: 1.5;
        animation: textSlideUp 0.5s ease-out 0.4s both;
      }
      
      .modal-close-btn {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 32px;
        height: 32px;
        border: none;
        background: #f3f4f6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #6b7280;
        transition: all 0.2s ease;
        animation: closeBtnFadeIn 0.5s ease-out 0.5s both;
      }
      
      .modal-close-btn:hover {
        background: #e5e7eb;
        color: #374151;
        transform: scale(1.1);
      }
      
      @keyframes modalFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
      }
      
      @keyframes modalSlideIn {
        from { 
          opacity: 0;
          transform: translateY(-20px) scale(0.95);
        }
        to { 
          opacity: 1;
          transform: translateY(0) scale(1);
        }
      }
      
      @keyframes iconBounce {
        0% { 
          opacity: 0;
          transform: scale(0.3) rotate(-180deg);
        }
        50% { 
          transform: scale(1.1) rotate(-90deg);
        }
        100% { 
          opacity: 1;
          transform: scale(1) rotate(0deg);
        }
      }
      
      @keyframes textSlideUp {
        from { 
          opacity: 0;
          transform: translateY(10px);
        }
        to { 
          opacity: 1;
          transform: translateY(0);
        }
      }
      
      @keyframes closeBtnFadeIn {
        from { 
          opacity: 0;
          transform: scale(0.8);
        }
        to { 
          opacity: 1;
          transform: scale(1);
        }
      }
      
      /* Modal close animation */
      .modal-success.closing {
        animation: modalFadeOut 0.2s ease-in forwards;
      }
      
      .modal-success.closing .modal-content {
        animation: modalSlideOut 0.2s ease-in forwards;
      }
      
      @keyframes modalFadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
      }
      
      @keyframes modalSlideOut {
        from { 
          opacity: 1;
          transform: translateY(0) scale(1);
        }
        to { 
          opacity: 0;
          transform: translateY(20px) scale(0.95);
        }
      }
  </style>
</head>
<div>
    @if(session('success'))
    <div id="successModal" class="modal-success">
      <div class="modal-content">
        <div class="modal-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 12L11 14L15 10M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <h3 class="modal-title">Berhasil!</h3>
        <p class="modal-message">{{ session('success') }}</p>
        {{-- 
        <button class="modal-close-btn" onclick="closeModal()">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
        --}}
      </div>
    </div>
    @endif
  
    <div class="container py-4" style="max-width:2000px !important;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="form-section-title mb-4">FORM Budget Rayon</h5>
                {{-- ================= FORM FILTER (GET) ================= --}}
                <form method="GET" action="{{ route('budgetrayon_form') }}">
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
                </form>

                {{-- ================= FORM SIMPAN (POST) ================= --}}
                @if($selectedRayon && $selectedTahun)
                    <form method="POST" action="{{ route('budgetrayon.save') }}">
                        @csrf
                        <input type="hidden" name="rayon" value="{{ $selectedRayon }}">
                        <input type="hidden" name="tahun" value="{{ $selectedTahun }}">

                        <div class="custom-table-container" style="overflow-x: auto;">
                            {{-- BRANDED --}}
                            <div style="text-align: left; color: black; font-weight: bold; border-radius: 8px 8px 0 0; padding: 8px 16px 8px 0; margin-left: 0;">
                                BRANDED
                            </div>
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th style="min-width: 40px;">No</th>
                                        <th style="min-width: 150px;">LOB</th>
                                        @foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $bulan)
                                            <th style="min-width: 100px;">{{ $bulan }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $lobList = ['ANAKONDA','BANTENG','CENDRAWASIH','RAJAWALI','SERIGALA'];
                                        $bulanList = range(1,12);
                                    @endphp
                                    @foreach($lobList as $i => $lob)
                                        <tr>
                                            <td>{{ $i+1 }}</td>
                                            <td style="text-align: left;">{{ $lob }}</td>
                                            @foreach($bulanList as $bulan)
                                                @php
                                                    $readonly = '';
                                                    $readonlyClass = '';
                                                    if ($selectedTahun < $currentYear) {
                                                        $readonly = 'readonly';
                                                        $readonlyClass = 'readonly-input';
                                                    } elseif ($selectedTahun == $currentYear && $bulan < $currentMonth) {
                                                        $readonly = 'readonly';
                                                        $readonlyClass = 'readonly-input';
                                                    }
                                                    $rawValue = $budgetrayon[$lob][$bulan] ?? 0;
                                                    $displayValue = number_format($rawValue, 0, '.', ',');
                                                @endphp
                                                <td>
                                                    <input type="text" 
                                                        inputmode="numeric"
                                                        min="0" 
                                                        class="form-control {{ $readonlyClass }} budget-format-input"
                                                        name="budget[{{ $lob }}][{{ $bulan }}]"
                                                        value="{{ $displayValue }}"
                                                        data-raw-value="{{ $rawValue }}"
                                                        {{ $readonly }}>
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            {{-- COMODITY (GVET) --}}
                            <div style="margin-top:30px; text-align: left; color: black; font-weight: bold; border-radius: 8px 8px 0 0; padding: 8px 16px 8px 0; margin-left: 0;">
                                COMODITY
                            </div>
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th style="min-width: 40px;">No</th>
                                        <th style="min-width: 150px;">LOB</th>
                                        @foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $bulan)
                                            <th style="min-width: 100px;">{{ $bulan }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td style="text-align: left;">GVET</td>
                                        @foreach($bulanList as $bulan)
                                            @php
                                                $readonly = '';
                                                $readonlyClass = '';
                                                if ($selectedTahun < $currentYear) {
                                                    $readonly = 'readonly';
                                                    $readonlyClass = 'readonly-input';
                                                } elseif ($selectedTahun == $currentYear && $bulan < $currentMonth) {
                                                    $readonly = 'readonly';
                                                    $readonlyClass = 'readonly-input';
                                                }
                                                $rawValue = $budgetrayon['GVET'][$bulan] ?? 0;
                                                $displayValue = number_format($rawValue, 0, '.', ',');
                                            @endphp
                                            <td>
                                                <input type="text" 
                                                    inputmode="numeric"
                                                    min="0" 
                                                    class="form-control {{ $readonlyClass }} budget-format-input"
                                                    name="budget[GVET][{{ $bulan }}]"
                                                    value="{{ $displayValue }}"
                                                    data-raw-value="{{ $rawValue }}"
                                                    {{ $readonly }}>
                                            </td>
                                        @endforeach
                                    </tr>
                                </tbody>
                            </table>
                            <script>
                                // Format input as currency with comma, but submit as plain number
                                document.addEventListener('DOMContentLoaded', function() {
                                    function formatNumber(n) {
                                        n = n.replace(/[^0-9]/g, '');
                                        if (!n) return '';
                                        return parseInt(n, 10).toLocaleString('en-US');
                                    }
                                    function unformatNumber(n) {
                                        return n.replace(/[^0-9]/g, '');
                                    }
                                    document.querySelectorAll('.budget-format-input').forEach(function(input) {
                                        // On focus, show plain number
                                        input.addEventListener('focus', function() {
                                            let val = unformatNumber(input.value);
                                            input.value = val;
                                            setTimeout(() => input.select(), 0);
                                        });
                                        // On blur, format with comma
                                        input.addEventListener('blur', function() {
                                            let val = unformatNumber(input.value);
                                            input.value = val ? parseInt(val, 10).toLocaleString('en-US') : '';
                                        });
                                        // On input, format as user types
                                        input.addEventListener('input', function(e) {
                                            let cursorPos = input.selectionStart;
                                            let val = unformatNumber(input.value);
                                            input.value = val ? parseInt(val, 10).toLocaleString('en-US') : '';
                                            // Try to restore cursor position
                                            input.setSelectionRange(input.value.length, input.value.length);
                                        });
                                    });

                                    // On form submit, convert all to plain number
                                    let form = document.querySelector('form[action="{{ route('budgetrayon.save') }}"]');
                                    if (form) {
                                        form.addEventListener('submit', function() {
                                            form.querySelectorAll('.budget-format-input').forEach(function(input) {
                                                input.value = unformatNumber(input.value);
                                            });
                                        });
                                    }
                                });
                            </script>
                        </div>

                        <div class="mt-4 text-end">
                            <button 
                            {{-- disabled  --}}
                            type="submit" class="btn px-4" style="background-color: #6c7ee1; border-radius: 10px; color: #fff; border: none;">Simpan</button>
                        </div>
                    </form>
                @endif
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
        {{-- <button onclick="closeModal()" style="
            margin-top:12px; padding:6px 24px; border:none; border-radius:6px; background:#4ade80; color:#fff; font-weight:500; font-size:1rem; cursor:pointer;">
            Tutup
        </button> --}}
    </div>
</div>
</div>

<script>
  function closeModal() {
    const modal = document.getElementById('successModal');
    if (modal) {
      modal.classList.add('closing');
      setTimeout(() => {
        modal.style.display = 'none';
        modal.classList.remove('closing');
      }, 200);
    }
  }

  // Auto-close modal after 4 seconds
  window.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('successModal');
    if (modal) {
      setTimeout(() => {
        closeModal();
      }, 4000);
    }
  });
</script>
{{-- </html> --}}