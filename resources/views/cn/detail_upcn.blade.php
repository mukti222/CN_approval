@extends('master')
@section('content')
<script>
    document.addEventListener("DOMContentLoaded", function () {
      const target = document.querySelector('.approval');
      let animationId = null; // buat simpan ID animasi
  
      if (target) {
        const observer = new IntersectionObserver((entries, observer) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              const totalScroll = target.scrollWidth;
              const duration = 5500; // 5.5 detik
              const startTime = performance.now();
  
              function scrollStep(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                target.scrollLeft = totalScroll * progress;
  
                if (progress < 1) {
                  animationId = requestAnimationFrame(scrollStep);
                }
              }
  
              animationId = requestAnimationFrame(scrollStep);
  
              // Stop observer agar tidak scroll ulang
              observer.unobserve(target);
            }
          });
        }, {
          threshold: 0.1
        });
  
        // Kalau user interaksi scroll secara manual, batalkan animasi
        target.addEventListener('wheel', () => {
          if (animationId) cancelAnimationFrame(animationId);
          animationId = null;
        });
        target.addEventListener('touchstart', () => {
          if (animationId) cancelAnimationFrame(animationId);
          animationId = null;
        });
  
        observer.observe(target);
      }
    });
  </script>
  


<style>

    .detail-upcn-container {
        background: #f7fafc;
        border-radius: 16px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.07);
        padding: 20px;
        margin-top: 32px;
        margin-bottom: 32px;
    }
    .detail-upcn-title {
        font-size: 2.1rem;
        font-weight: 700;
        color: #2d5fa4;
        margin-bottom: 1.2rem;
        letter-spacing: 1px;
        text-shadow: 0 2px 8px #e3f2fd;
        text-align: center;
    }
    .detail-upcn-table {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(44, 62, 80, 0.07);
        background: #fff;
        margin-bottom: 20px;
    }
    .detail-upcn-table th, .detail-upcn-table td {
        vertical-align: middle;
        text-align: left;
        padding: 13px 8px;
        font-size: 15px;
        border: none;
    }
    .detail-upcn-table thead th {
        background: linear-gradient(90deg, #b2d8f7 0%, #b2c7f7 100%);
        color: #2d5fa4;
        font-weight: bold;
        border: none;
        letter-spacing: 0.5px;
        text-align: center;
    }
    .detail-upcn-table tbody tr {
        transition: background 0.2s;
    }
    .detail-upcn-table tbody tr:hover {
        background: #eaf6fb;
    }
    .detail-upcn-table td {
        border-bottom: 1px solid #e9ecef;
    }
    .detail-upcn-table tr:last-child td {
        border-bottom: none;
    }
    @media (max-width: 991px) {
        .detail-upcn-title {
            font-size: 1.3rem;
        }
        .detail-upcn-table th, .detail-upcn-table td {
            font-size: 13px;
            padding: 7px 2px;
        }
        .detail-upcn-container {
            padding: 15px;
        }
    }
    .table-responsive {
        scrollbar-width: thin; /* Firefox */
        scrollbar-color: #aad0ff #f7fafc; /* Firefox */
    }
    
    /* Webkit scrollbar styling */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f7fafc;
        border-radius: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: #aad0ff;
        border-radius: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #8bc0ff;
    }
    
    .approval-action-stack {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 8px 0;
    }
    
    .badge-rejected, .badge-approved, .badge-waiting {
        /* font-size: 14px; */
        border-radius: 12px;
        padding-top:    4px;
        padding-bottom: 4px;
        padding-left:   10px;
        padding-right:  10px;
        font-weight: 600;
        box-shadow: 0 2px 8px #ffd6d6;
        margin-bottom: 0;
        display: inline-block;
    }
    
    .badge-rejected {
        background: #ffb3b3;
        color: #b30000;
        box-shadow: 0 2px 8px #ffd6d6;
    }
    
    .badge-approved {
        background: #7fffa1;
        color: #0a7d2c;
        box-shadow: 0 2px 8px #baffc9;
    }
    
    .badge-waiting {
        background: #ffe0a3;
        color: #b38f00;
        box-shadow: 0 2px 8px #ffe6b3;
    }
    
    .btn-note {
        background: #fffbe6;
        color: #b38f00;
        border: 1px solid #ffe066;
        border-radius: 8px;
        padding: 6px 18px;
        font-weight: 500;
        transition: background 0.2s;
        margin-bottom: 0;
        width: 120px;
    }
    
    .btn-note:hover {
        background: #fff3bf;
        color: #997a00;
    }
    
    .btn-revise {
        background: #e6f7ff;
        color: #0077b6;
        border: 1px solid #90e0ef;
        border-radius: 8px;
        padding: 6px 18px;
        font-weight: 500;
        transition: background 0.2s;
        width: 120px;
    }
    .btn-revise:hover {
        background: #caf0f8;
        color: #023e8a;
    }
    
    
    .approval-action-stack {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .btn-tindakan {
        background: #9ab2fa;
        color: #1a237e;
        border: 1px solid #90a4ae;
        border-radius: 15px;
        padding-left: 18px;
        padding-right: 18px;
        padding-top: 3px;
        padding-bottom: 3px;
        font-weight: 500;
        transition: background 0.2s;
        width: 120px;
        font-size: 14px;
        animation: pulseBtn 2.2s infinite;
    }
    @keyframes pulseBtn {
        0% { box-shadow: 0 0 0 0 rgba(154,178,250, 0.5); }
        70% { box-shadow: 0 0 0 10px rgba(154,178,250, 0); }
        100% { box-shadow: 0 0 0 0 rgba(154,178,250, 0); }
    }
    .btn-tindakan:hover {
        background: #c5cae9;
        color: #0d1333;
    }
    .ripplestyle-completion-card {
      position: relative;
      width: 100%;
      height: 80px;
      background: linear-gradient(135deg, #00d4aa 0%, #00b894 50%, #00a085 100%);
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 212, 170, 0.3);
      overflow: hidden;
      cursor: pointer;
      transition: all 0.3s ease;
    margin-bottom: 40px;
    margin-top: 30px;
    }
    .ripplestyle-completion-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 212, 170, 0.4);
      
    }
    .ripplestyle-card-content {
      position: relative;
      z-index: 2;
      padding: 0px;
      padding-left: 25px;
      color: white;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .ripplestyle-card-title {
      font-size: 24px;
      font-weight: 700;
      margin: 0 0 8px 0;
      text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .ripplestyle-card-subtitle {
      font-size: 14px;
      opacity: 0.9;
      margin: 0;
      font-weight: 400;
    }
    .ripplestyle-success-icon {
      position: absolute;
      right: 25px;
      top: 40%;
      transform: translateY(-50%);
      font-size: 40px;
      opacity: 1;
    }
    .ripplestyle-ripple-obj {
      pointer-events: none;
      width: 100%;
      height: 100%;
      position: absolute;
      top: 0;
      left: 0;
      z-index: 1;
      fill: rgba(59, 59, 59, 0.478);
    }
    .ripplestyle-ripple-obj use {
      opacity: 0;
    }
    .ripplestyle-card-decoration {
      position: absolute;
      top: -50px;
      right: -50px;
      width: 100px;
      height: 100px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }
    .ripplestyle-card-decoration-2 {
      position: absolute;
      bottom: -30px;
      left: -30px;
      width: 60px;
      height: 60px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 50%;
    }
</style>

<div class="container detail-upcn-container" style="height: 100%;">
    {{-- tombol kembali --}}
    <div class="d-flex align-items-center mb-2">
        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm" style="border-radius: 20px; padding: 4px 16px;">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>        
    </div>
    {{-- ==== --}}
    {{-- ================================= approval selesai --}}
     @php 
        $rolesToCheck = ['AS', 'RAM', 'MS', 'SSO', 'AR', 'PE', 'SM', 'CGM', 'FAM'];
        $allApproved = true;
        foreach ($rolesToCheck as $role) {
            $approval = $upcn_approvals->where('role', $role)->first();
            if (!$approval || $approval->status !== 'Approved') {
                $allApproved = false;
                break;
            }
        }
     @endphp

     @if($allApproved)
     <div class="ripplestyle-completion-card-wrapper" id="completionCardWrapper">
        <div style=" margin-bottom:20px ;position: absolute; top: 0; left: 0; visibility: hidden">
            <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
              <symbol id="circle-ripple" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="50" />
              </symbol>
            </svg>
        </div>
        <div class="ripplestyle-completion-card js-ripple-btn" id="completionCard">
            <div class="ripplestyle-card-decoration"></div>
            <div class="ripplestyle-card-decoration-2"></div>
            <div class="ripplestyle-card-content" style="padding-right: 0px;">
              <div class="ripplestyle-card-title" style="font-size: 1.3rem; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 0;">
                Approval Selesai</span>
              </div>
            </div>
            <div class="ripplestyle-success-icon" style="z-index: 100;">
                {{-- <a href="{{ route('print_upcn', ['id' => $upcn->id]) }}" target="_blank"
                   onclick="event.stopPropagation();"
                   style="background: #fff; color: #00a085; border: none; border-radius: 15px; padding: 7px 20px; font-size: 1.2rem; font-weight: bolder; box-shadow: 0 2px 8px rgba(0,0,0,0.06); cursor: pointer; transition: box-shadow 0.2s; text-decoration: none; display: inline-block;">
                    Generate PDF
                </a> --}}
                <a id="generatePdfBtn"
                href="{{ route('print_upcn', ['id' => $upcn->id]) }}"
                target="_blank"
                style="background: #fff; color: #00a085; border: none; border-radius: 15px; padding: 7px 20px; font-size: 1.2rem; font-weight: bolder; box-shadow: 0 2px 8px rgba(0,0,0,0.06); cursor: pointer; transition: box-shadow 0.2s; text-decoration: none; display: inline-block;">
                 Generate PDF
                </a>
            </div>
            <svg class="ripplestyle-ripple-obj">
              <use width="2" height="2" xlink:href="#circle-ripple" class="js-ripple" />
            </svg>
        </div>
     </div>
     @endif
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}} 
    {{-- ================================== Detail/Header ===================================== --}}
    <div style="display: flex; gap: 20px;">
        <!-- Tabel Kiri -->
        <div style="flex: 1;">
            <table class="table detail-upcn-table">
                <thead>
                    <tr>
                        <th colspan="5" style="text-align: center; background: linear-gradient(90deg, #b2d8f7 0%, #86a8f7 100%); color: #2d5fa4; font-weight: bold; font-size: 16px; padding: 15px;">
                            <h3 style="font-size: 1.2rem; font-weight: bold; color: #2d5fa4;">DETAIL UPCN</h3>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th style="width: 23%;">Tanggal Dibuat</th>
                        <td style="width: 23%;">{{ $upcn->tanggal_dibuat }}</td>
                        <td style="border-bottom: 0px !important;"></td>
                        <th style="width: 23%;">Nama AE/Rayon</th>
                        <td style="width: 23%;">{{ $upcn->namaae }}</td>
                    </tr>
                    <tr>
                        <th style="width: 23%;">Sektor</th>
                        <td style="width: 23%;">{{ $upcn->sektor }}</td>
                        <td style="border-bottom: 0px !important;"></td>
                        <th style="width: 23%;">Rencana Transfer</th>
                        <td style="width: 23%;">{{ $upcn->rencanatransfer }}</td>
                    </tr>
                    <tr>
                        <th style="width: 23%;">No. Outlet</th>
                        <td style="width: 23%;">{{ $upcn->nomeroutlet }}</td>
                        <td style="border-bottom: 0px !important;"></td>
                        <th style="width: 23%;">Nama Penerima</th>
                        <td style="width: 23%;">{{ $upcn->penerima_nama }}</td>
                    </tr>
                    <tr>
                        <th style="width: 23%;">Nama Outlet</th>
                        <td style="width: 23%;">{{ $upcn->namaoutlet }}</td>
                        <td style="border-bottom: 0px !important;"></td>
                        <th style="width: 23%;">Bank Penerima</th>
                        <td style="width: 23%;">{{ $upcn->penerima_bank }}</td>
                    </tr>
                    <tr>
                        <th style="width: 23%;">Alamat</th>
                        <td style="width: 23%;">{{ $upcn->alamat }}</td>
                        <td style="border-bottom: 0px !important;"></td>
                        <th style="width: 23%;">No. Rekening</th>
                        <td style="width: 23%;">{{ $upcn->penerima_norek }}</td>
                    </tr>
                    <tr>
                        <th style="width: 23%;">Kota</th>
                        <td style="width: 23%;">{{ $upcn->kota }}</td>
                        <td style="border-bottom: 0px !important;"></td>
                        <th style="width: 23%;">Jabatan</th>
                        <td style="width: 23%;">{{ $upcn->penerima_jabatan }}</td>
                    </tr>
                    <tr>
                        <th style="width: 23%;">Telp/HP</th>
                        <td style="width: 23%;">{{ $upcn->telp }}</td>
                        <td style="border-bottom: 0px !important;"></td>
                        <th style="width: 23%;">No. HP Penerima</th>
                        <td style="width: 23%;">{{ $upcn->penerima_nohp }}</td>
                    </tr>
                    <tr>
                        <th style="width: 23%;">Cabang</th>
                        <td style="width: 23%;">{{ $upcn->cabang }}</td>
                        <td style="border-bottom: 0px !important;"></td>
                        <th style="width: 23%;">Nominal CN</th>
                        <td style="width: 23%;">{{ $upcn->penerima_nominal_cn }}</td>
                    </tr>
                    <tr>
                        <th style="width: 23%;">Nama AS</th>
                        <td style="width: 23%;">{{ $upcn->namaas }}</td>
                        <td style="border-bottom: 0px !important;"></td>
                        <th style="width: 23%;"></th>
                        <td style="width: 23%;"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    {{-- ================================== Detail/Header ===================================== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}} 
    {{-- ================================== table sales ======================================== --}}
    <div class="mt-4">
        <h3 class="m-0 font-weight-bold text-primary" style="font-size: 1.2rem; padding: 12px 0 12px 8px; text-align:left;">Data Laporan Sales</h3>
        <div class="table-responsive">
            <table class="table detail-upcn-table">
                <thead>
                    <tr>
                        <th style="text-align: center;">No</th>
                        <th style="text-align: center;">Tgl/ Bulan/ Tahun</th>
                        <th style="text-align: center;">Kode Produk</th>
                        <th style="text-align: center;">Nama Produk</th>
                        <th style="text-align: center;">No Faktur</th>
                        <th style="text-align: center;">Unit</th>
                        <th style="text-align: center;">Harga Khusus</th>
                        <th style="text-align: center;">Total Sales</th>
                        <th style="text-align: center;">CN/Unit (Rp)</th>
                        <th style="text-align: center;">Total CN (Rp)</th>
                        <th style="text-align: center;">Tanggal Lunas</th>
                        {{-- <th style="text-align: center;">Status Approval</th> --}}
                    </tr>
                </thead>
                <tbody class="margin-bottom-3">
                    @foreach($upcn_sales as $i => $sales)
                    <tr>
                        <td style="text-align: center;">{{ $i+1 }}</td>
                        <td style="text-align: center;">{{ $sales->tanggal }}</td>
                        <td style="text-align: center;">{{ $sales->kode_produk }}</td>
                        <td style="text-align: center;">{{ $sales->nama_produk }}</td>
                        <td style="text-align: center;">{{ $sales->no_faktur }}</td>
                        <td style="text-align: center;">{{ $sales->unit }}</td>
                        <td style="text-align: center;">{{ $sales->harga_khusus }}</td>
                        <td style="text-align: center;">{{ $sales->total_sales }}</td>
                        <td style="text-align: center;">{{ $sales->cn_per_unit }}</td>
                        <td style="text-align: center;">{{ $sales->total_cn }}</td>
                        <td style="text-align: center;">{{ $sales->tanggal_lunas }}</td>
                        {{-- <td style="text-align: center;">{{ $sales->status_approval }}</td> --}}
                    </tr>
                    @endforeach
                    @php
                        $total_unit = $upcn_sales->sum(function($item) { return is_numeric($item->unit) ? (float)$item->unit : 0; });
                        $total_harga_khusus = $upcn_sales->sum(function($item) { return is_numeric($item->harga_khusus) ? (float)$item->harga_khusus : 0; });
                        $total_total_sales = $upcn_sales->sum(function($item) { return is_numeric($item->total_sales) ? (float)$item->total_sales : 0; });
                        $total_cn_per_unit = $upcn_sales->sum(function($item) { return is_numeric($item->cn_per_unit) ? (float)$item->cn_per_unit : 0; });
                        $total_total_cn = $upcn_sales->sum(function($item) { return is_numeric($item->total_cn) ? (float)$item->total_cn : 0; });
                    @endphp
                    <tr style="font-weight:bold; background:#f0f4fa;">
                        <td colspan="5" style="text-align:right;">TOTAL</td>
                        <td style="text-align: center;">
                            {{-- {{ number_format($total_unit, 0, ',', '.') }} --}}
                        </td>
                        <td style="text-align: center;">
                            {{-- {{ number_format($total_harga_khusus, 0, ',', '.') }} --}}
                        </td>
                        <td style="text-align: center;">
                            {{ number_format($total_total_sales, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center;">
                            {{ number_format($total_cn_per_unit, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center;">
                            {{ number_format($total_total_cn, 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    {{-- ================================== END table sales ======================================== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- woik --}}
    {{-- ======================== tampilan approval status UPCN ======================== --}}
    <div class="mt-4">
        <h3 class="m-0 font-weight-bold text-primary" style="font-size: 1.2rem; padding: 12px 0 12px 8px; text-align:left;">Approval Status</h3>
        <div class="table-responsive approval" style="overflow-x: auto; scrollbar-width: thin; scrollbar-color: #aad0ff #f7fafc;">
            <table class="table detail-upcn-table" style="min-width: 1200px; width: 100%;">
                <thead>
                    <tr>
                        <th colspan='3' style="text-align: center; background-color: #e9ecef; color: #495057; width: 220px;">Pemohon</th>
                        <th colspan='3' style="text-align: center; background-color: #e9ecef; color: #495057; width: 120px;">DIVALIDASI</th>
                        <th colspan='2' style="text-align: center; background-color: #e9ecef; color: #495057; width: 120px;">MENGETAHUI</th>
                        <th colspan='2' style="text-align: center; background-color: #e9ecef; color: #495057; width: 120px;">Menyetujui</th>
                    </tr>
                </thead>
                <tbody>
                    @if($upcn_approvals->count() > 0)
                        {{-- row badge dan button approval  --}}
                        <tr>
                            @php
                                $currentUser = Auth::user();
                            @endphp
                            {{-- td Pembuat AE --}}
                            {{-- <td style="text-align: center; background-color: #fff; font-weight: bold; width: 120px; font-size: 12px;">
                                <i class="fas fa-calendar-alt me-2"></i>Tanggal dibuat:<br>
                                <span style="color: #495057; font-size: 12px; width: 120px; display: inline-block;">{{ $upcn->created_at ? $upcn->created_at->format('d M Y') : '-' }}</span>
                            
                            </td> --}}
                            <td style="text-align: center; background-color: #fff; font-weight: bold; width: 120px; font-size: 12px;">
                                <i class="fas fa-calendar-alt me-2"></i>Tanggal dibuat:<br>
                                <span style="color: #495057; font-size: 12px; width: 120px; display: inline-block;">
                                    {{ $upcn->created_at ? \Carbon\Carbon::parse($upcn->created_at)->format('d M Y') : '-' }}
                                </span>
                            </td>
                            


                            {{-- td AS --}}
                            <td style="text-align: center; font-weight: bold; background-color: #fff; width: 120px; gap:5px;">
                                @php
                                    $asApproval = $upcn_approvals->where('role', 'AS')->first();
                                    $aeApproval = $upcn_approvals->where('role', 'AE')->first();
                                    $hasASRole = false;
                                    if ($currentUser) {
                                        $hasASRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'AS')
                                            ->exists();
                                    }
                                    $aeSubmitted = $aeApproval && in_array($aeApproval->status, ['Submitted', 'Approved']);
                                @endphp

                                {{-- Jika sudah approve, tampilkan badge --}}
                                @if($asApproval && $asApproval->status == 'Approved')
                                    <span class="badge badge-approved">Disetujui</span>
                                    <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $asApproval->id }}">
                                        <i class="fas fa-sticky-note"></i> See note
                                    </button>
                                {{-- Jika sudah reject --}}
                                @elseif($asApproval && $asApproval->status == 'Rejected')
                                    <div class="approval-action-stack">
                                        <span class="badge badge-rejected">Ditolak</span>
                                        @if($asApproval && $asApproval->note)
                                            <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $asApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                        @endif
                                        @php
                                            $isAE = false;
                                            if (Auth::check()) {
                                                $isAE = \DB::table('upcn_role_user')
                                                    ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                                    ->where('upcn_role_user.user_id', Auth::id())
                                                    ->where('upcn_roles.role', 'AE')
                                                    ->exists();
                                            }
                                        @endphp
                                        @if($isAE)
                                            {{-- 
                                            <button class="btn btn-revise" type="button" ="window.location.href='{{ route('revise_upcn', ['id' => $upcn->id]) }}'">
                                                <i class="fas fa-edit"></i> Revise
                                            </button> 
                                            --}}
                                            <a href="{{ route('revise_upcn', ['id' => $upcn->id]) }}" class="btn btn-revise">
                                                <i class="fas fa-edit"></i> Revise
                                            </a>               
                                        @endif
                                    </div>
                                {{-- Jika belum, dan user punya role AS serta AE sudah submit/approve, tampilkan tombol tindakan --}}
                                @elseif($hasASRole && $aeSubmitted)
                                    {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModal('{{ $upcn->id }}', 'AS')">
                                        <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button> --}}
                                    <button class="btn btn-tindakan as-action-btn" 
                                       type="button" 
                                       data-upcn-id="{{ $upcn->id }}" 
                                       data-action-type="AS">
                                       <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button>
                                {{-- Jika status lain --}}
                                @else
                                    <span class="badge badge-waiting">Menunggu</span>
                                @endif
                            </td>

                            {{-- td RAM RAM --}}
                            <td style=" background-color: rgba(13, 110, 253, 0.1); text-align: center; font-weight: bold;  background-color: #fff; width: 120px;">
                                @php 
                                    $ramApproval = $upcn_approvals->where('role', 'RAM')->first();
                                    $asApproval = $upcn_approvals->where('role', 'AS')->first();
                                    $hasRAMRole = false;
                                    if ($currentUser) {
                                        $hasRAMRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'RAM')
                                            ->exists();
                                    }
                                    $asApproved = $asApproval && $asApproval->status == 'Approved';
                                @endphp

                                {{-- logika  --}}
                                @if($ramApproval && $ramApproval->status == 'Approved')
                                    <span class="badge badge-approved">Disetujui</span>
                                    <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $ramApproval->id }}">
                                        <i class="fas fa-sticky-note"></i> See note
                                    </button>
                                @elseif($ramApproval && $ramApproval->status == 'Rejected')
                                    <div class="approval-action-stack">
                                        <span class="badge badge-rejected">Ditolak</span>
                                        @if($ramApproval && $ramApproval->note)
                                            <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $ramApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                        @endif
                                        @php
                                            $isAE = false;
                                            if (Auth::check()) {
                                                $isAE = \DB::table('upcn_role_user')
                                                    ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                                    ->where('upcn_role_user.user_id', Auth::id())
                                                    ->where('upcn_roles.role', 'AE')
                                                    ->exists();
                                            }
                                        @endphp
                                        @if($isAE)
                                            {{-- <button class="btn btn-revise" type="button" ="window.location.href='{{ route('revise_upcn', ['id' => $upcn->id]) }}'">
                                                <i class="fas fa-edit"></i> Revise
                                            </button> --}}
                                            <a href="{{ route('revise_upcn', ['id' => $upcn->id]) }}" class="btn btn-revise">
                                                <i class="fas fa-edit"></i> Revise
                                            </a> 
                                        @endif
                                    </div>
                                @elseif($hasRAMRole && $asApproved)
                                    {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModal('{{ $upcn->id }}', 'RAM')">
                                        <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button>
                                     --}}
                                     <button class="btn btn-tindakan ram-action-btn" 
                                     type="button" 
                                     data-upcn-id="{{ $upcn->id }}" 
                                     data-action-type="RAM">
                                     <i class="fas fa-cogs me-1"></i>Tindakan
                                        </button>
                                @else
                                    <span class="badge badge-waiting">Menunggu</span>
                                @endif
                            </td>

                            {{-- td MS MS --}}
                            <td style="text-align: center; font-weight: bold; background-color: #fff; width: 120px;">
                                @php
                                    $msApproval = $upcn_approvals->where('role', 'MS')->first();
                                    $ramApproval = $upcn_approvals->where('role', 'RAM')->first();
                                    $hasMSRole = false;
                                    if ($currentUser) {
                                        $hasMSRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'MS')
                                            ->exists();
                                    }
                                    $ramApproved = $ramApproval && $ramApproval->status == 'Approved';
                                @endphp
                                @if($msApproval && $msApproval->status == 'Approved')
                                    <span class="badge badge-approved">Disetujui</span>
                                    <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $msApproval->id }}">
                                        <i class="fas fa-sticky-note"></i> See note
                                    </button>

                                @elseif($msApproval && $msApproval->status == 'Rejected')
                                    <div class="approval-action-stack">
                                        <span class="badge badge-rejected">Ditolak</span>
                                        @if($msApproval && $msApproval->note)
                                            <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $msApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                        @endif
                                        @php
                                            $isAE = false;
                                            if (Auth::check()) {
                                                $isAE = \DB::table('upcn_role_user')
                                                    ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                                    ->where('upcn_role_user.user_id', Auth::id())
                                                    ->where('upcn_roles.role', 'AE')
                                                    ->exists();
                                            }
                                        @endphp
                                        @if($isAE)
                                            {{-- <button class="btn btn-revise" type="button" ="window.location.href='{{ route('revise_upcn', ['id' => $upcn->id]) }}'">
                                                <i class="fas fa-edit"></i> Revise
                                            </button> --}}
                                            <a href="{{ route('revise_upcn', ['id' => $upcn->id]) }}" class="btn btn-revise">
                                                <i class="fas fa-edit"></i> Revise
                                            </a> 
                                        @endif
                                    </div>
                                @elseif($hasMSRole && $ramApproved)
                                    {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModal('{{ $upcn->id }}', 'MS')">
                                        <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button> --}}
                                    <button class="btn btn-tindakan ms-action-btn" 
                                        type="button" 
                                        data-upcn-id="{{ $upcn->id }}" 
                                        data-action-type="MS">
                                        <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button>
                                @else
                                    <span class="badge badge-waiting">Menunggu</span>
                                @endif
                            </td>

                            {{-- td SSO SSO --}}
                            <td style="text-align: center; font-weight: bold; background-color: #fff; width: 120px;">
                                @php
                                    $ssoApproval = $upcn_approvals->where('role', 'SSO')->first();
                                    $msApproval = $upcn_approvals->where('role', 'MS')->first();
                                    $hasSSORole = false;
                                    if ($currentUser) {
                                        $hasSSORole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'SSO')
                                            ->exists();
                                    }
                                    $msApproved = $msApproval && $msApproval->status == 'Approved';
                                @endphp
                                @if($ssoApproval && $ssoApproval->status == 'Approved')
                                    <span class="badge badge-approved">Disetujui</span>
                                    <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $ssoApproval->id }}">
                                        <i class="fas fa-sticky-note"></i> See note
                                    </button>
                                @elseif($ssoApproval && $ssoApproval->status == 'Rejected')
                                    <div class="approval-action-stack">
                                        <span class="badge badge-rejected">Ditolak</span>
                                        @if($ssoApproval && $ssoApproval->note)
                                            <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $ssoApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                        @endif
                                        @php
                                            $isAE = false;
                                            if (Auth::check()) {
                                                $isAE = \DB::table('upcn_role_user')
                                                    ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                                    ->where('upcn_role_user.user_id', Auth::id())
                                                    ->where('upcn_roles.role', 'AE')
                                                    ->exists();
                                            }
                                        @endphp
                                        @if($isAE)
                                            {{-- <button class="btn btn-revise" type="button" ="window.location.href='{{ route('revise_upcn', ['id' => $upcn->id]) }}'">
                                                <i class="fas fa-edit"></i> Revise
                                            </button> --}}
                                            <a href="{{ route('revise_upcn', ['id' => $upcn->id]) }}" class="btn btn-revise">
                                                <i class="fas fa-edit"></i> Revise
                                            </a> 
                                        @endif
                                    </div>
                                @elseif($hasSSORole && $msApproved)
                                    {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModal('{{ $upcn->id }}', 'SSO')">
                                        <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button> --}}
                                    <button class="btn btn-tindakan sso-action-btn" 
                                        type="button" 
                                        data-upcn-id="{{ $upcn->id }}" 
                                        data-action-type="SSO">
                                        <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button>
                                @else
                                    <span class="badge badge-waiting">Menunggu</span>
                                @endif
                            </td>

                            {{-- td AR AR --}}
                            <td style="text-align: center; font-weight: bold; background-color: #fff; width: 120px;">
                                @php
                                    $arApproval = $upcn_approvals->where('role', 'AR')->first();
                                    $ssoApproval = $upcn_approvals->where('role', 'SSO')->first();
                                    $hasARRole = false;
                                    if ($currentUser) {
                                        $hasARRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'AR')
                                            ->exists();
                                    }
                                    $ssoApproved = $ssoApproval && $ssoApproval->status == 'Approved';
                                @endphp
                                @if($hasARRole && $ssoApproved)
                                    @if($arApproval && $arApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $arApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @elseif($arApproval && $arApproval->status == 'Rejected')
                                        <span class="badge badge-rejected">Ditolak</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $arApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @else
                                        <div class="d-flex flex-column gap-1">
                                            {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModal('{{ $upcn->id }}', 'AR')">
                                                <i class="fas fa-cogs me-1"></i>Tindakan
                                            </button> --}}
                                            <button class="btn btn-tindakan AR-action-btn" 
                                            type="button" 
                                            data-upcn-id="{{ $upcn->id }}" 
                                            data-action-type="AR">
                                            <i class="fas fa-cogs me-1"></i>Tindakan
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    @if($arApproval)
                                        @if($arApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $arApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                        @elseif($arApproval->status == 'Rejected')
                                            <div class="approval-action-stack">
                                                <span class="badge badge-rejected">Ditolak</span>
                                                @if($arApproval && $arApproval->note)
                                                    <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $arApproval->id }}">
                                                        <i class="fas fa-sticky-note"></i> See note
                                                    </button>
                                                @endif
                                                @php
                                                    $isAE = false;
                                                    if (Auth::check()) {
                                                        $isAE = \DB::table('upcn_role_user')
                                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                                            ->where('upcn_role_user.user_id', Auth::id())
                                                            ->where('upcn_roles.role', 'AE')
                                                            ->exists();
                                                    }
                                                @endphp
                                                @if($isAE)
                                                    {{-- <button class="btn btn-revise" type="button" ="window.location.href='{{ route('revise_upcn', ['id' => $upcn->id]) }}'">
                                                        <i class="fas fa-edit"></i> Revise
                                                    </button> --}}
                                                    <a href="{{ route('revise_upcn', ['id' => $upcn->id]) }}" class="btn btn-revise">
                                                        <i class="fas fa-edit"></i> Revise
                                                    </a> 
                                                @endif
                                            </div>
                                        @elseif($arApproval->status == 'Submitted')
                                            <span class="badge badge-waiting">Diajukan</span>
                                        @else
                                    <span class="badge badge-waiting">Menunggu</span>
                                        @endif
                                @else
                                        <span class="badge badge-waiting">Menunggu</span>
                                    @endif
                                @endif
                            </td>

                            {{-- td PE PE --}}
                            <td style="text-align: center; font-weight: bold; background-color: #fff; width: 120px;">
                                @php
                                    $peApproval = $upcn_approvals->where('role', 'PE')->first();
                                    $arApproval = $upcn_approvals->where('role', 'AR')->first();
                                    $hasPERole = false;
                                    if ($currentUser) {
                                        $hasPERole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'PE')
                                            ->exists();
                                    }
                                    $arApproved = $arApproval && $arApproval->status == 'Approved';
                                @endphp
                                @if($peApproval && $peApproval->status == 'Approved')
                                    <span class="badge badge-approved">Disetujui</span>
                                    <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $peApproval->id }}">
                                        <i class="fas fa-sticky-note"></i> See note
                                    </button>
                                @elseif($peApproval && $peApproval->status == 'Rejected')
                                    <div class="approval-action-stack">
                                        <span class="badge badge-rejected">Ditolak</span>
                                        @if($peApproval && $peApproval->note)
                                            <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $peApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                        @endif
                                        @php
                                            $isAE = false;
                                            if (Auth::check()) {
                                                $isAE = \DB::table('upcn_role_user')
                                                    ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                                    ->where('upcn_role_user.user_id', Auth::id())
                                                    ->where('upcn_roles.role', 'AE')
                                                    ->exists();
                                            }
                                        @endphp
                                        @if($isAE)
                                            {{-- <button class="btn btn-revise" type="button" ="window.location.href='{{ route('revise_upcn', ['id' => $upcn->id]) }}'">
                                                <i class="fas fa-edit"></i> Revise
                                            </button> --}}                                            
                                            <a href="{{ route('revise_upcn', ['id' => $upcn->id]) }}" class="btn btn-revise">
                                                <i class="fas fa-edit"></i> Revise
                                            </a> 
                                        @endif
                                    </div>
                                @elseif($hasPERole && $arApproved)
                                    {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModal('{{ $upcn->id }}', 'PE')">
                                        <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button> --}}
                                    <button class="btn btn-tindakan PE-action-btn" 
                                    type="button" 
                                    data-upcn-id="{{ $upcn->id }}" 
                                    data-action-type="PE">
                                    <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button>
                                @else
                                    <span class="badge badge-waiting">Menunggu</span>
                                @endif
                            </td>

                            {{-- td SM SM --}}
                            <td style="text-align: center; font-weight: bold; background-color: #fff; width: 120px;">
                                @php
                                    $smApproval = $upcn_approvals->where('role', 'SM')->first();
                                    $peApproval = $upcn_approvals->where('role', 'PE')->first();
                                    $hasSMRole = false;
                                    if ($currentUser) {
                                        $hasSMRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'SM')
                                            ->exists();
                                    }
                                    $peApproved = $peApproval && $peApproval->status == 'Approved';
                                @endphp
                                @if($hasSMRole && $peApproved)
                                    @if($smApproval && $smApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $smApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @elseif($smApproval && $smApproval->status == 'Rejected')
                                        <span class="badge badge-rejected">Ditolak</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $smApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @else
                                        <div class="d-flex flex-column gap-1">
                                            {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModal('{{ $upcn->id }}', 'SM')">
                                                <i class="fas fa-cogs me-1"></i>Tindakan
                                            </button> --}}
                                            <button class="btn btn-tindakan SM-action-btn" 
                                            type="button" 
                                            data-upcn-id="{{ $upcn->id }}" 
                                            data-action-type="SM">
                                            <i class="fas fa-cogs me-1"></i>Tindakan
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    @if($smApproval)
                                        @if($smApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $smApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                        @elseif($smApproval->status == 'Rejected')
                                            <div class="approval-action-stack">
                                                <span class="badge badge-rejected">Ditolak</span>
                                                @if($smApproval && $smApproval->note)
                                                    <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $smApproval->id }}">
                                                        <i class="fas fa-sticky-note"></i> See note
                                                    </button>
                                                @endif
                                                @php
                                                    $isAE = false;
                                                    if (Auth::check()) {
                                                        $isAE = \DB::table('upcn_role_user')
                                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                                            ->where('upcn_role_user.user_id', Auth::id())
                                                            ->where('upcn_roles.role', 'AE')
                                                            ->exists();
                                                    }
                                                @endphp
                                                @if($isAE)
                                                    {{-- <button class="btn btn-revise" type="button" ="window.location.href='{{ route('revise_upcn', ['id' => $upcn->id]) }}'">
                                                        <i class="fas fa-edit"></i> Revise
                                                    </button> --}}
                                                    <a href="{{ route('revise_upcn', ['id' => $upcn->id]) }}" class="btn btn-revise">
                                                        <i class="fas fa-edit"></i> Revise
                                                    </a>
                                                @endif
                                            </div>
                                        @elseif($smApproval->status == 'Submitted')
                                            <span class="badge badge-waiting">Diajukan</span>
                                        @else
                                    <span class="badge badge-waiting">Menunggu</span>
                                        @endif
                                @else
                                        <span class="badge badge-waiting">Menunggu</span>
                                    @endif
                                @endif
                            </td>

                            {{-- td CGM CGM --}}
                            <td style="text-align: center; font-weight: bold; background-color: #fff; width: 120px;">
                                @php
                                    $cgmApproval = $upcn_approvals->where('role', 'CGM')->first();
                                    $smApproval = $upcn_approvals->where('role', 'SM')->first();
                                    $hasCGMRole = false;
                                    if ($currentUser) {
                                        $hasCGMRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'CGM')
                                            ->exists();
                                    }
                                    $smApproved = $smApproval && $smApproval->status == 'Approved';
                                @endphp
                                @if($hasCGMRole && $smApproved)
                                    @if($cgmApproval && $cgmApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $cgmApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @elseif($cgmApproval && $cgmApproval->status == 'Rejected')
                                        <span class="badge badge-rejected">Ditolak</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $cgmApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @else
                                        <div class="d-flex flex-column gap-1">
                                            {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModal('{{ $upcn->id }}', 'CGM')">
                                                <i class="fas fa-cogs me-1"></i>Tindakan
                                            </button> --}}
                                            <button class="btn btn-tindakan CGM-action-btn" 
                                            type="button" 
                                            data-upcn-id="{{ $upcn->id }}" 
                                            data-action-type="CGM">
                                            <i class="fas fa-cogs me-1"></i>Tindakan
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    @if($cgmApproval)
                                        @if($cgmApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $cgmApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                        @elseif($cgmApproval->status == 'Rejected')
                                            <div class="approval-action-stack">
                                                <span class="badge badge-rejected">Ditolak</span>
                                                @if($cgmApproval && $cgmApproval->note)
                                                    <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $cgmApproval->id }}">
                                                        <i class="fas fa-sticky-note"></i> See note
                                                    </button>
                                                @endif
                                                @php
                                                    $isAE = false;
                                                    if (Auth::check()) {
                                                        $isAE = \DB::table('upcn_role_user')
                                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                                            ->where('upcn_role_user.user_id', Auth::id())
                                                            ->where('upcn_roles.role', 'AE')
                                                            ->exists();
                                                    }
                                                @endphp
                                                @if($isAE)
                                                    {{-- <button class="btn btn-revise" type="button" ="window.location.href='{{ route('revise_upcn', ['id' => $upcn->id]) }}'">
                                                        <i class="fas fa-edit"></i> Revise
                                                    </button> --}}
                                                    <a href="{{ route('revise_upcn', ['id' => $upcn->id]) }}" class="btn btn-revise">
                                                        <i class="fas fa-edit"></i> Revise
                                                    </a> 
                                                @endif
                                            </div>
                                        @elseif($cgmApproval->status == 'Submitted')
                                            <span class="badge badge-waiting">Diajukan</span>
                                        @else
                                    <span class="badge badge-waiting">Menunggu</span>
                                        @endif
                                @else
                                        <span class="badge badge-waiting">Menunggu</span>
                                    @endif
                                @endif
                            </td>

                            {{-- td FAM FAM --}}
                            <td style="text-align: center; font-weight: bold; background-color: #fff; width: 120px;">
                                @php
                                    $famApproval = $upcn_approvals->where('role', 'FAM')->first();
                                    $cgmApproval = $upcn_approvals->where('role', 'CGM')->first();
                                    $hasFAMRole = false;
                                    if ($currentUser) {
                                        $hasFAMRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'FAM')
                                            ->exists();
                                    }
                                    $cgmApproved = $cgmApproval && $cgmApproval->status == 'Approved';
                                @endphp
                                @if($hasFAMRole && $cgmApproved)
                                    @if($famApproval && $famApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $famApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @elseif($famApproval && $famApproval->status == 'Rejected')
                                        <span class="badge badge-rejected">Ditolak</span>
                                        <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $famApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @else
                                        <div class="d-flex flex-column gap-1">
                                            {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModal('{{ $upcn->id }}', 'FAM')">
                                                <i class="fas fa-cogs me-1"></i>Tindakan
                                            </button> --}}
                                            <button class="btn btn-tindakan FAM-action-btn" 
                                            type="button" 
                                            data-upcn-id="{{ $upcn->id }}" 
                                            data-action-type="FAM">
                                            <i class="fas fa-cogs me-1"></i>Tindakan
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    @if($famApproval)
                                        @if($famApproval->status == 'Approved')
                                            <span class="badge badge-approved">Disetujui</span>
                                            <button style="margin-top: 10px;" class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $famApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                        @elseif($famApproval->status == 'Rejected') 
                                            <div class="approval-action-stack">
                                                <span class="badge badge-rejected">Ditolak</span>
                                                @if($famApproval && $famApproval->note)
                                                    <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $famApproval->id }}">
                                                        <i class="fas fa-sticky-note"></i> See note
                                                    </button>
                                                @endif
                                                @php
                                                    $isAE = false;
                                                    if (Auth::check()) {
                                                        $isAE = \DB::table('upcn_role_user')
                                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                                            ->where('upcn_role_user.user_id', Auth::id())
                                                            ->where('upcn_roles.role', 'AE')
                                                            ->exists();
                                                    }
                                                @endphp
                                                @if($isAE)
                                                    {{-- <button class="btn btn-revise" type="button" ="window.location.href='{{ route('revise_upcn', ['id' => $upcn->id]) }}'">
                                                        <i class="fas fa-edit"></i> Revise
                                                    </button> --}}
                                                    <a href="{{ route('revise_upcn', ['id' => $upcn->id]) }}" class="btn btn-revise">
                                                        <i class="fas fa-edit"></i> Revise
                                                    </a> 
                                                @endif
                                            </div>
                                        @elseif($famApproval->status == 'Submitted')
                                            <span class="badge badge-waiting">Diajukan</span>
                                        @else
                                    <span class="badge badge-waiting">Menunggu</span>
                                        @endif
                                @else
                                        <span class="badge badge-waiting">Menunggu</span>
                                    @endif
                                @endif
                            </td>
                        </tr>

                        {{-- row NAMA LENGKAP USER--}}
                        <tr>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff; width: 120px;">
                                {{ $users_by_role['AE'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff; width: 120px;">
                                {{ $users_by_role['AS'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff; width: 120px;">
                                {{ $users_by_role['RAM'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff; width: 120px;">
                                {{ $users_by_role['MS'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff; width: 120px;">
                                {{ $users_by_role['SSO'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff; width: 120px;">
                                {{ $users_by_role['AR'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff; width: 120px;">
                                {{ $users_by_role['PE'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff; width: 120px;">
                                {{ $users_by_role['SM'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff; width: 120px;">
                                {{ $users_by_role['CGM'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff; width: 120px;">
                                {{ $users_by_role['FAM'] ?? 'N/A' }}
                            </td>
                        </tr>

                        {{-- row ROLE  --}}
                        <tr>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff; width: 120px;">AE</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff; width: 120px;">AS</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff; width: 120px;">RAM</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff; width: 120px;">MS</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff; width: 120px;">SSO</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff; width: 120px;">AR</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff; width: 120px;">PE</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff; width: 120px;">SM</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff; width: 120px;">CGM</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff; width: 120px;">FAM</td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="10" style="text-align: center; color: #6c757d; padding: 40px; background-color: #fff;">
                                <i class="fas fa-info-circle me-2"></i>Tidak ada data approval status
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    {{-- ======================== END tampilan approval status UPCN ======================== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}   
</div>

{{-- Modal untuk note approval --}}
@foreach($upcn_approvals as $approval)
    @if($approval->note)
    <div class="modal fade" id="noteModal-{{ $approval->id }}" tabindex="-1" aria-labelledby="noteModalLabel-{{ $approval->id }}" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="noteModalLabel-{{ $approval->id }}">Catatan Approval ({{ $approval->role }})</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" style="">
            {{ $approval->note }}
          </div>
        </div>
      </div>
    </div>
    @endif
@endforeach

<!-- Modal Tindakan Approval -->
<div class="modal fade" id="actionApprovalModal" tabindex="-1" aria-labelledby="actionApprovalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="actionApprovalForm" method="POST">
        @csrf
        <input type="hidden" name="upcn_id" id="modal_upcn_id">
        <input type="hidden" name="role" id="modal_role">
        <div class="modal-header">
          <h5 class="modal-title" id="actionApprovalModalLabel">Tindakan Approval</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="modal_note" class="form-label">Catatan</label>
            <input type="text" name="note" id="modal_note" class="form-control" placeholder="Catatan (wajib jika reject)" style="font-size: 12px;">
          </div>
        </div>
        <div class="d-flex justify-content-center align-items-center" style="padding-right: 10px; padding-bottom: 20px; padding-left: 10px; gap: 10%;">
          {{-- <button type="button" class="btn btn-success" style="width: 35%;" onclick="submitActionApproval('approve')">
            <i class="fas fa-check me-1"></i>Approve
          </button>
          <button type="button" class="btn btn-danger" style="width: 35%;" onclick="submitActionApproval('reject')">
            <i class="fas fa-times me-1"></i>Reject
          </button> --}}
            <button type="button" class="btn btn-success action-approval" data-action="approve" style="width: 35%;"> 
                <i class="fas fa-check me-1"></i>Approve
            </button>

            <button type="button" class="btn btn-danger action-approval" data-action="reject" style="width: 35%;"> 
                <i class="fas fa-times me-1"></i>Reject
            </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Warning untuk Note kosong saat Reject -->
<div class="modal fade " id="noteWarningModal" tabindex="-1" aria-labelledby="noteWarningModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="noteWarningModalLabel">Peringatan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Catatan harus diisi
        <br>
         jika ingin melakukan <b>Reject</b>.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
        </div>
    </div>
</div>

{{-- Approval Action --}}
<script>
function openActionModal(upcnId, role) {
    document.getElementById('modal_upcn_id').value = upcnId;
    document.getElementById('modal_role').value = role;
    document.getElementById('modal_note').value = '';
    var modal = new bootstrap.Modal(document.getElementById('actionApprovalModal'));
    modal.show();
}
 
function submitActionApproval(actionType) {
    var form = document.getElementById('actionApprovalForm');
    var noteInput = document.getElementById('modal_note');
    var upcnId = document.getElementById('modal_upcn_id').value;
    var role = document.getElementById('modal_role').value;
    var actionUrl = '';
    if (actionType === 'approve') {
        actionUrl = "{{ route('upcn.approval.approve') }}";
    } else {
        actionUrl = "{{ route('upcn.approval.reject') }}";
        if (!noteInput.value.trim()) {
            var modal = new bootstrap.Modal(document.getElementById('noteWarningModal'));
            modal.show();
            return;
        }
    }
    form.action = actionUrl;
    form.submit();
}
</script>
@endsection 
@push('styles')
<style>
.ripplestyle-completion-card-wrapper {
    height: 0;
    overflow: visible;
    transition: height 0.5s cubic-bezier(.4,0,.2,1);
}
.ripplestyle-completion-card-wrapper.show {
    height: 100px; /* Atur sesuai tinggi card */
    margin-bottom: 40px;
}
.ripplestyle-completion-card {
    opacity: 0;
    transform: translateY(-30px);
    transition: opacity 0.5s, transform 0.5s;
}
.ripplestyle-completion-card.visible {
    opacity: 1;
    transform: translateY(0);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var wrapper = document.getElementById('completionCardWrapper');
    var card = document.getElementById('completionCard');
    if (wrapper && card) {
        setTimeout(function() {
            wrapper.classList.add('show');
            // Setelah wrapper selesai (0.5 detik), baru munculkan card
            setTimeout(function() {
                card.classList.add('visible');
            }, 500);
        }, 500);
    }
});
</script>
@endpush 
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/1.20.3/TweenMax.min.js"></script>
<script>
    var ripple = (function() {
      function rippleAnimation(event) {
        var tl = new TimelineLite(),
            rippleObj = this.querySelectorAll(".js-ripple"),
            scaleRatio = farthestCornerOffset(event);

        tl.fromTo(rippleObj, 2, {
          x: event.offsetX,
          y: event.offsetY,
          transformOrigin: "50% 50%",
          scale: 0,
          opacity: 1
        },{
          opacity: 0,
          scale: scaleRatio
        });
      }
      function autoRippleAnimation(button) {
        var tl = new TimelineLite(),
            rippleObj = button.querySelectorAll(".js-ripple"),
            rect = button.getBoundingClientRect(),
            fixedX = -20,
            fixedY = rect.height / 2,
            scaleRatio = Math.max(rect.width, rect.height) * 2;
        tl.fromTo(rippleObj, 1, { // durasi animasi dipercepat dari 2 ke 1 detik
          x: fixedX,
          y: fixedY,
          transformOrigin: "50% 50%",
          scale: 0,
          opacity: 1
        },{
          opacity: 0,
          scale: scaleRatio
        });
      }
      function farthestCornerOffset(event) {
        var rect = event.target.getBoundingClientRect(),
            x = event.clientX,
            y = event.clientY,
            deltaX = Math.max(Math.abs(rect.left - x), rect.right - x),
            deltaY = Math.max(Math.abs(rect.top - y), rect.bottom - y);
        return Math.sqrt(Math.pow(deltaX, 2) + Math.pow(deltaY, 2));
      }
      function arrayize(arrayLike) {
        return Array.prototype.slice.call(arrayLike);
      }
      function attachAnimation(button) {
        button.addEventListener("click", rippleAnimation);
      }
      function startAutoPlay() {
        var buttons = document.getElementsByClassName("js-ripple-btn");
        var button = buttons[0];
        if (button) {
          // Ripple pertama kali setelah 1 detik
          setTimeout(function() {
            autoRippleAnimation(button);
            // Setelah itu, ripple setiap 3 detik
            setInterval(function() {
              autoRippleAnimation(button);
            }, 3000);
          }, 1000);
        }
      }
      return {
        init: function() {
          setTimeout(startAutoPlay, 0);
        },
      };
    })();
    ripple.init();

    // tindakan AS
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.as-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-upcn-id');
            const action = this.getAttribute('data-action-type');
            openActionModal(id, action);
        });
    });
    });

    // tindakan RAM
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ram-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-upcn-id');
            const action = this.getAttribute('data-action-type');
            openActionModal(id, action);
        });
    });
    });

    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ms-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-upcn-id');
            const action = this.getAttribute('data-action-type');
            openActionModal(id, action);
        });
    });
    });

    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.sso-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-upcn-id');
            const action = this.getAttribute('data-action-type');
            openActionModal(id, action);
        });
    });
    });
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.AR-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-upcn-id');
            const action = this.getAttribute('data-action-type');
            openActionModal(id, action);
        });
    });
    });
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.PE-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-upcn-id');
            const action = this.getAttribute('data-action-type');
            openActionModal(id, action);
        });
    });
    });
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.SM-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-upcn-id');
            const action = this.getAttribute('data-action-type');
            openActionModal(id, action);
        });
    });
    });
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.CGM-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-upcn-id');
            const action = this.getAttribute('data-action-type');
            openActionModal(id, action);
        });
    });
    });
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.FAM-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-upcn-id');
            const action = this.getAttribute('data-action-type');
            openActionModal(id, action);
        });
    });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById("generatePdfBtn");
        btn.addEventListener("click", function (event) {
            event.stopPropagation(); // sama persis fungsinya
        });
    });
    document.addEventListener("DOMContentLoaded", function () {
        // pilih semua tombol dengan class "action-approval"
        const buttons = document.querySelectorAll(".action-approval");

        buttons.forEach(function (btn) {
            btn.addEventListener("click", function () {
                const action = btn.getAttribute("data-action");
                submitActionApproval(action); // panggil fungsi sama seperti onclick
            });
        });
    });
        
</script>
@endpush 