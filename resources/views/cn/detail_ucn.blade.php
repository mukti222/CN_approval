@extends('master')
@section('content')
<style>
    .td-approval{
        display: flex;
        flex-direction: column;
        gap: 10px;
        align-items: center;
        justify-content: center;
    }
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
    .approval-action-stack {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 8px 0;
    }
    .badge-rejected, .badge-approved, .badge-waiting {
        font-size: 14px;
        border-radius: 12px;
        padding: 6px 18px;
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
    .detail-upcn-table th,
    /* .detail-upcn-table td {
        width: 20%;
    } */
    .detail-upcn-table td[colspan="5"],
    .detail-upcn-table th[colspan="5"] {
        width: auto;
    }
    .detail-upcn-table .td-blank1 {
        width: 2% !important;
        min-width: 10px;
        max-width: 30px;
        padding: 0;
    }
    .td-blank{
        /* width: 10px !important; */
        /* background-color: cadetblue !important; */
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
</style>
<div class="container detail-upcn-container">
    <div class="d-flex align-items-center mb-2">
        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm" style="border-radius: 20px; padding: 4px 16px;">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>        
    </div>

    @php
        // Ambil status approval untuk masing-masing role
        $rolesToCheck = ['AS', 'RAM', 'PE', 'SM', 'CGM'];
        $allApproved = true;
        foreach ($rolesToCheck as $role) {
            $approval = $ucn_approvals->where('role', $role)->first();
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
            Approval Selesai</div>
        </div>
        {{-- <div class="ripplestyle-success-icon" style="z-index: 100;">
            <a href="{{ route('print_ucn', ['id' => $ucn->id]) }}" target="_blank"
               onclick="event.stopPropagation();"
               style="background: #fff; color: #00a085; border: none; border-radius: 15px; padding: 7px 20px; font-size: 1.2rem; font-weight: bolder; box-shadow: 0 2px 8px rgba(0,0,0,0.06); cursor: pointer; transition: box-shadow 0.2s; text-decoration: none; display: inline-block;">
                Generate PDF
            </a>
        </div> --}}
        <div class="ripplestyle-success-icon" style="z-index: 100; pointer-events: auto;">
            <a href="{{ route('print_ucn', ['id' => $ucn->id]) }}" target="_blank"
               style="background: #fff; color: #00a085; border: none; border-radius: 15px;
                      padding: 7px 20px; font-size: 1.2rem; font-weight: bolder;
                      box-shadow: 0 2px 8px rgba(0,0,0,0.06); cursor: pointer;
                      transition: box-shadow 0.2s; text-decoration: none; display: inline-block;">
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
    {{-- ==== --}}   
    {{-- ========== TABLE HEADER ========== --}}
    <div class="table-responsive">
        <table class="table detail-upcn-table" style="table-layout: ; width: 100%;">
            <thead>
                <tr>
                    <th colspan="5" style="text-align: center; background: linear-gradient(90deg, #b2d8f7 0%, #86a8f7 100%); color: #2d5fa4; font-weight: bold; font-size: 16px; padding: 15px;">
                        <h3 style="font-size: 1.2rem; font-weight: bold; color: #2d5fa4;">DETAIL FORM UCN</h3>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="width: 23%;">No Form</th>
                    <td style="width: 23%;">{{ $ucn->no }}</td>
                    <td class="td-blank" style="border-bottom: 0px !important;"></td>
                    <th style="width: 23%;">Periode Awal</th>
                    <td style="width: 23%;">{{ $ucn->periode_awal }}</td>
                </tr>
                <tr>
                    <th style="width: 23%;">Tanggal Pengajuan</th>
                    <td style="width: 23%;">{{ $ucn->tanggal_pengajuan }}</td>
                    <td class="td-blank" style="border-bottom: 0px !important;"></td>
                    <th style="width: 23%;">Periode Akhir</th>
                    <td style="width: 23%;">{{ $ucn->periode_akhir }}</td>
                </tr>
                <tr>
                    <th style="width: 23%;">Nama Pelanggan</th>
                    <td style="width: 23%;">{{ $ucn->nama_pelanggan }}</td>
                    <td class="td-blank" style="border-bottom: 0px !important;"></td>
                    <th style="width: 23%;">Penerima Nama</th>
                    <td style="width: 23%;">{{ $ucn->penerima_nama }}</td>
                </tr>
                <tr>
                    <th style="width: 23%;">Penerima Jabatan</th>
                    <td style="width: 23%;">{{ $ucn->penerima_jabatan }}</td>
                    <td class="td-blank" style="border-bottom: 0px !important;"></td>
                    <th style="width: 23%;">Penerima No HP</th>
                    <td style="width: 23%;">{{ $ucn->penerima_nohp }}</td>
                </tr>
                <tr>
                    <th style="width: 23%;">Alasan Pemberian CN</th>
                    <td style="width: 23%;">{{ $ucn->alasan_pemberian_cn }}</td>
                    <td class="td-blank" style="border-bottom: 0px !important;"></td>
                    <th style="width: 23%;"></th>
                    <td style="width: 23%;"></td>
                </tr> 
            </tbody>
        </table>
    </div>
    {{-- ========== TABLE HEADER ========== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}   
    {{-- ========== Table Produk ========= --}}
    <div class="mt-4">
        <h3 class="m-0 font-weight-bold text-primary" style="font-size: 1.2rem; padding: 12px 0 12px 8px; text-align:left;">Data Produk, Harga, dan CN</h3>
        <div class="table-responsive">
            <table class="table detail-upcn-table">
                <thead>
                    <tr>
                        <th style="text-align: center; white-space: nowrap;">No</th>
                        <th style="text-align: center; white-space: nowrap;">LOB</th>
                        <th style="text-align: center; white-space: nowrap;">Kode Produk</th>
                        <th style="text-align: center; white-space: nowrap;">Nama Produk</th>
                        <th style="text-align: center; white-space: nowrap;">HET (Excl)</th>
                        <th style="text-align: center; white-space: nowrap;">Harga Khusus (Excl)</th>
                        <th style="text-align: center; white-space: nowrap;">HET vs HK (%)</th>
                        <th style="text-align: center; white-space: nowrap;">CN / Unit (Rp)</th>
                        <th style="text-align: center; white-space: nowrap;">HET vs Harga Akhir (%)</th>
                        <th style="text-align: center; white-space: nowrap;">Harga Akhir (HK - CN)</th>
                        <th style="text-align: center; white-space: nowrap;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ucn_informasi_produk_hargadan_cn as $i => $produk)
                    <tr>
                        <td style="text-align: center;">{{ $i+1 }}</td>
                        <td style="text-align: center;">{{ $produk->lob }}</td>
                        <td style="text-align: center;">{{ $produk->kode_produk }}</td>
                        <td style="text-align: center;">{{ $produk->nama_produk }}</td>
                        <td style="text-align: center;">{{ $produk->het }}</td>
                        <td style="text-align: center;">{{ $produk->harga_khusus }}</td>
                        <td style="text-align: center;">{{ $produk->het_vs_hk }}</td>
                        <td style="text-align: center;">{{ $produk->cn }}</td>
                        <td style="text-align: center;">{{ $produk->het_vs_harga_akhir }}</td>
                        <td style="text-align: center;">{{ $produk->harga_akhir }}</td>
                        <td style="text-align: center;">{{ $produk->keterangan }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{-- ========== Table Produk ========= --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}   
    {{-- ========== tampilan approval status --}}
    <div class="mt-4">
        <h3 class="m-0 font-weight-bold text-primary" style="font-size: 1.2rem; padding: 12px 0 12px 8px; text-align:left;">Approval Status</h3>
        <div class="table-responsive" style="overflow-x: auto; scrollbar-width: thin; scrollbar-color: #aad0ff #f7fafc;">
            <table class="table detail-upcn-table" style="min-width: 800px; width: 100%;">
                <thead>
                    <tr>
                        <th colspan="2"  style="text-align: center; background-color: #e9ecef; color: #495057; min-width: 120px;">Mengusulkan</th>
                        <th colspan="2" style="text-align: center; background-color: #e9ecef; color: #495057; min-width: 200px;">Menyetujui</th>
                        <th colspan="2" style="text-align: center; background-color: #e9ecef; color: #495057; min-width: 200px;">Mengetahui</th>
                    </tr>
                </thead>
                <tbody>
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
                    @if($ucn_approvals->count() > 0)
                        <tr>
                            {{-- <td style="text-align: center; background-color: #fff; font-weight: bold;">
                                <i class="fas fa-calendar-alt me-2"></i>Dibuat pada:<br>
                                <span style="color: #495057;">{{ $ucn->created_at ? $ucn->created_at->format('d M Y') : '1 Juni 2025' }}</span>
                                </td> --}}
                            <td style="text-align: center; background-color: #fff; font-weight: bold;">
                                <i class="fas fa-calendar-alt me-2"></i>Dibuat pada:<br>
                                <span style="color: #495057;">
                                    {{ $ucn->created_at ? \Carbon\Carbon::parse($ucn->created_at)->format('d M Y') : '1 Juni 2025' }}
                                </span>
                            </td>
                            
                            
                            {{-- td AS AS AS AS --}}
                            <td  style="text-align: center; font-weight: bold; background-color: #fff;">
                               <div class="td-approval" style="">
                               @php
                                    $asApproval = $ucn_approvals->where('role', 'AS')->first();
                                    $currentUser = Auth::user();
                                    $hasASRole = false;
                                    if ($currentUser) {
                                        $hasASRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'AS')
                                            ->exists();
                                    }
                                @endphp






                                @if($asApproval && $asApproval->status == 'Approved')
                                    <span class="badge badge-approved">Disetujui</span>
                                    @if($asApproval->note)
                                        {{-- note pada disetujui td AS AS AS AS --}}
                                        <button class="btn btn-note" type="button" 
                                        data-bs-toggle="modal"
                                        data-bs-target="#noteModal-{{ $asApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @endif
                                @elseif($asApproval && $asApproval->status == 'Rejected')
                                {{-- tambahan baru :  format baru div pembungkus --}}
                                <div class="approval-action-stack">
                                    <span class="badge badge-rejected">Ditolak</span>
                                    @if($asApproval && $asApproval->note)
                                        <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $asApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @endif
                                    @if($isAE)
                                        {{-- <button class="btn btn-revise" type="button" onclick="window.location.href='{{ 
                                             route('revise_ucn', ['id' => $ucn->id]) }}'">
                                            <i class="fas fa-edit"></i> Revise
                                        </button> --}}
                                        <a href="{{ route('revise_ucn', ['id' => $ucn->id]) }}" class="btn btn-revise">
                                            <i class="fas fa-edit"></i> Revise
                                        </a>                                        
                                    @endif
                                </div>
                                </div>
                                    {{-- BUTTON REVISE --}}
                                    {{-- BUTTON REVISE --}}
                                    {{-- BUTTON REVISE --}}                                    
                                    {{-- BUTTON REVISE --}}

                                    @elseif($hasASRole)
                                    {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModalUCN('{{ $ucn->id }}', 'AS')">
                                        <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button> --}}
                                    <button class="btn btn-tindakan as-action-btn" 
                                            type="button" 
                                            data-ucn-id="{{ $ucn->id }}" 
                                            data-action-type="AS">
                                        <i class="fas fa-cogs me-1"></i>Tindakan
                                    </button>
                                @else
                                    <span class="badge badge-waiting">Menunggu</span>
                                @endif
                                </div>
                            </td>

                            {{-- td RAM RAM --}}
                            <td class=""  style="text-align: center; font-weight: bold; background-color: #fff;">
                                <div class="td-approval" style="">
                                @php
                                    $ramApproval = $ucn_approvals->where('role', 'RAM')->first();
                                    $asApproval = $ucn_approvals->where('role', 'AS')->first();
                                    $hasRAMRole = false;
                                    if ($currentUser) {
                                        $hasRAMRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'RAM')
                                            ->exists();
                                    }
                                    // Cek apakah AS sudah approved
                                    $asApproved = $asApproval && $asApproval->status == 'Approved';
                                @endphp
                                @if($hasRAMRole && $asApproved)




                                    @if($ramApproval && $ramApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                        @if($asApproval->note)
                                          <button class="btn btn-note" type="button" data-bs-toggle="modal" 
                                          data-bs-target="#noteModal-{{ $ramApproval->id }}">
                                              <i class="fas fa-sticky-note"></i> See note
                                          </button>
                                        @endif



                                    @elseif($ramApproval && $ramApproval->status == 'Rejected')
                                        <div class="approval-action-stack">
                                            <span class="badge badge-rejected">Ditolak</span>
                                            @if($ramApproval && $ramApproval->note)
                                                <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $ramApproval->id }}">
                                                    <i class="fas fa-sticky-note"></i> See note woik
                                                </button>
                                            @endif
                                            @if($isAE)
                                                {{-- <button class="btn btn-revise" type="button" onclick="window.location.href='{{ route('revise_ucn', ['id' => $ucn->id]) }}'">
                                                    <i class="fas fa-edit"></i> Revise
                                                </button> --}}
                                                <button class="btn btn-revise revise-td-ram" 
                                                        type="button" 
                                                        data-url="{{ route('revise_ucn', ['id' => $ucn->id]) }}">
                                                    <i class="fas fa-edit"></i> Revise
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModalUCN('{{ $ucn->id }}', 'RAM')">
                                            <i class="fas fa-cogs me-1"></i>Tindakan
                                        </button> --}}
                                        <button class="btn btn-tindakan ram-action-btn" 
                                          type="button" 
                                          data-ucn-id="{{ $ucn->id }}" 
                                          data-action-type="RAM">
                                          <i class="fas fa-cogs me-1"></i>Tindakan
                                        </button>
                                    @endif
                                @else
                                    {{-- Badge status untuk user tanpa role RAM atau AS belum approved --}}
                                    @if($ramApproval)
                                        @if($ramApproval->status == 'Approved')
                                            <span class="badge badge-approved">Disetujui</span>
                                            {{-- <span class="badge badge-approved">Disetujui</span> --}}
                                            @if($ramApproval->note)
                                                {{-- note pada disetujui td AS AS AS AS --}}
                                                <button class="btn btn-note" type="button" 
                                                data-bs-toggle="modal"
                                                data-bs-target="#noteModal-{{ $ramApproval->id }}">
                                                    <i class="fas fa-sticky-note"></i> See note
                                                </button>
                                            @endif
                                        @elseif($ramApproval->status == 'Rejected')
                                        <div class="approval-action-stack">
                                            <span class="badge badge-rejected">Ditolak</span>
                                            @if($ramApproval && $ramApproval->note)
                                                <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $ramApproval->id }}">
                                                    <i class="fas fa-sticky-note"></i> See note
                                                </button>
                                            @endif
                                            @if($isAE)
                                                {{-- <button class="btn btn-revise" type="button" onclick="window.location.href='{{ route('revise_ucn', ['id' => $ucn->id]) }}'">
                                                    <i class="fas fa-edit"></i> Revise
                                                </button> --}}
                                                <button class="btn btn-revise revise-td-ram" 
                                                type="button" 
                                                data-url="{{ route('revise_ucn', ['id' => $ucn->id]) }}">
                                                <i class="fas fa-edit"></i> Revise
                                                </button>
                                            @endif
                                        </div>
                                        @elseif($ramApproval->status == 'Submitted')
                                            <span class="badge bg-info">Diajukan</span>
                                        @else
                                            <span class="badge badge-waiting">Menunggu</span>
                                        @endif
                                    @else
                                        <span class="badge badge-waiting">Menunggu</span>
                                    @endif
                                @endif
                                </div>                                                  
                            </td>

                            {{-- td PE PE --}}
                            <td class="" style="text-align: center; font-weight: bold; background-color: #fff;">
                                <div class="td-approval" style="">
                                @php
                                    $peApproval = $ucn_approvals->where('role', 'PE')->first();
                                    $ramApproval = $ucn_approvals->where('role', 'RAM')->first();
                                    $hasPERole = false;
                                    if ($currentUser) {
                                        $hasPERole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'PE')
                                            ->exists();
                                    }
                                    // Cek apakah RAM sudah approved
                                    $ramApproved = $ramApproval && $ramApproval->status == 'Approved';
                                @endphp
                                @if($hasPERole && $ramApproved)




                                    @if($peApproval && $peApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>


                                    @elseif($peApproval && $peApproval->status == 'Rejected')
                                    <div class="approval-action-stack">
                                        <span class="badge badge-rejected">Ditolak</span>
                                        @if($peApproval && $peApproval->note)
                                            <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $peApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                        @endif
                                        @if($isAE)
                                            {{-- <button class="btn btn-revise" type="button" onclick="window.location.href='{{ route('revise_ucn', ['id' => $ucn->id]) }}'">
                                                <i class="fas fa-edit"></i> Revise
                                            </button> --}}
                                            <button class="btn btn-revise revise-td-ram" 
                                            type="button" 
                                            data-url="{{ route('revise_ucn', ['id' => $ucn->id]) }}">
                                            <i class="fas fa-edit"></i> Revise
                                            </button>
                                        @endif
                                    </div>
                                    @else
                                        {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModalUCN('{{ $ucn->id }}', 'PE')">
                                            <i class="fas fa-cogs me-1"></i>Tindakan
                                        </button> --}}
                                        <button class="btn btn-tindakan pe-action-btn" 
                                          type="button" 
                                          data-ucn-id="{{ $ucn->id }}" 
                                          data-action-type="PE">
                                          <i class="fas fa-cogs me-1"></i>Tindakan
                                        </button>
                                    @endif
                                @else
                                    {{-- Badge status untuk user tanpa role PE atau RAM belum approved --}}
                                    @if($peApproval)
                                        @if($peApproval->status == 'Approved')
                                            <span class="badge badge-approved">Disetujui</span>
                                        @if($peApproval && $peApproval->note)
                                            <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $peApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                        @endif
                                        @elseif($peApproval->status == 'Rejected')
                                        <div class="approval-action-stack">
                                            <span class="badge badge-rejected">Ditolak</span>
                                            @if($peApproval && $peApproval->note)
                                                <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $peApproval->id }}">
                                                    <i class="fas fa-sticky-note"></i> See note
                                                </button>
                                            @endif
                                            @if($isAE)
                                            {{-- <button class="btn btn-revise" type="button" onclick="window.location.href='{{ route('revise_ucn', ['id' => $ucn->id]) }}'">
                                                <i class="fas fa-edit"></i> Revise
                                            </button> --}}
                                              <button class="btn btn-revise revise-td-ram" 
                                              type="button" 
                                              data-url="{{ route('revise_ucn', ['id' => $ucn->id]) }}">
                                              <i class="fas fa-edit"></i> Revise
                                              </button>
                                            @endif
                                        </div>
                                        @elseif($peApproval->status == 'Submitted')
                                            <span class="badge bg-info">Diajukan</span>
                                        @else
                                            <span class="badge badge-waiting">Menunggu</span>
                                        @endif
                                    @else
                                        <span class="badge badge-waiting">Menunggu</span>
                                    @endif
                                @endif
                                </div>                                                  
                            </td>

                            {{-- td SM SM --}}
                            <td class="" style="text-align: center; font-weight: bold; background-color: #fff;">
                                <div class="td-approval" style="">
                                @php
                                    $smApproval = $ucn_approvals->where('role', 'SM')->first();
                                    $peApproval = $ucn_approvals->where('role', 'PE')->first();
                                    $hasSMRole = false;
                                    if ($currentUser) {
                                        $hasSMRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'SM')
                                            ->exists();
                                    }
                                    // Cek apakah PE sudah approved
                                    $peApproved = $peApproval && $peApproval->status == 'Approved';
                                @endphp
                                @if($hasSMRole && $peApproved)
                                    @if($smApproval && $smApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                    @elseif($smApproval && $smApproval->status == 'Rejected')
                                    <div class="approval-action-stack">
                                        <span class="badge badge-rejected">Ditolak</span>
                                        @if($smApproval && $smApproval->note)
                                            <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $smApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                        @endif
                                        @if($isAE)
                                            {{-- <button class="btn btn-revise" type="button" onclick="window.location.href='{{ route('revise_ucn', ['id' => $ucn->id]) }}'">
                                                <i class="fas fa-edit"></i> Revise
                                            </button> --}}
                                            <button class="btn btn-revise revise-td-ram" 
                                            type="button" 
                                            data-url="{{ route('revise_ucn', ['id' => $ucn->id]) }}">
                                            <i class="fas fa-edit"></i> Revise
                                            </button>
                                        @endif
                                    </div>
                                    @else
                                        {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModalUCN('{{ $ucn->id }}', 'SM')">
                                            <i class="fas fa-cogs me-1"></i>Tindakan
                                        </button> --}}
                                        <button class="btn btn-tindakan sm-action-btn" 
                                          type="button" 
                                          data-ucn-id="{{ $ucn->id }}" 
                                          data-action-type="SM">
                                          <i class="fas fa-cogs me-1"></i>Tindakan
                                        </button>
                                    @endif
                                @else
                                    {{-- Badge status untuk user tanpa role SM atau PE belum approved --}}
                                    @if($smApproval)
                                        @if($smApproval->status == 'Approved')
                                            <span class="badge badge-approved">Disetujui</span>
                                            @if($smApproval->note)
                                            {{-- note pada disetujui td SM --}}
                                            <button class="btn btn-note" type="button" 
                                            data-bs-toggle="modal"
                                            data-bs-target="#noteModal-{{ $smApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                            @endif
                                        @elseif($smApproval->status == 'Rejected')
                                        <div class="approval-action-stack">
                                            <span class="badge badge-rejected">Ditolak</span>
                                            @if($smApproval && $smApproval->note)
                                                <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $smApproval->id }}">
                                                    <i class="fas fa-sticky-note"></i> See note
                                                </button>
                                            @endif
                                            @if($isAE)
                                                {{-- <button class="btn btn-revise" type="button" onclick="window.location.href='{{ route('revise_ucn', ['id' => $ucn->id]) }}'">
                                                    <i class="fas fa-edit"></i> Revise
                                                </button> --}}
                                                <button class="btn btn-revise revise-td-ram" 
                                                    type="button" 
                                                    data-url="{{ route('revise_ucn', ['id' => $ucn->id]) }}">
                                                    <i class="fas fa-edit"></i> Revise
                                                </button>
                                            @endif
                                        </div>
                                        @elseif($smApproval->status == 'Submitted')
                                            <span class="badge bg-info">Diajukan</span>
                                        @else
                                            <span class="badge badge-waiting">Menunggu</span>
                                        @endif
                                    @else
                                        <span class="badge badge-waiting">Menunggu</span>
                                    @endif
                                @endif
                                </div>                                                  
                            </td>

                            {{-- td CGM CGM --}}
                            <td class="" style="text-align: center; font-weight: bold; background-color: #fff;">
                                <div class="td-approval" style="">
                                @php
                                    $cgmApproval = $ucn_approvals->where('role', 'CGM')->first();
                                    $smApproval = $ucn_approvals->where('role', 'SM')->first();
                                    $hasCGMRole = false;
                                    if ($currentUser) {
                                        $hasCGMRole = \DB::table('upcn_role_user')
                                            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                                            ->where('upcn_role_user.user_id', $currentUser->id)
                                            ->where('upcn_roles.role', 'CGM')
                                            ->exists();
                                    }
                                    // Cek apakah SM sudah approved
                                    $smApproved = $smApproval && $smApproval->status == 'Approved';
                                @endphp
                                @if($hasCGMRole && $smApproved)
                                    @if($cgmApproval && $cgmApproval->status == 'Approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                        <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $cgmApproval->id }}">
                                            <i class="fas fa-sticky-note"></i> See note
                                        </button>
                                    @elseif($cgmApproval && $cgmApproval->status == 'Rejected')
                                    <div class="approval-action-stack">
                                        <span class="badge badge-rejected">Ditolak</span>
                                        @if($cgmApproval && $cgmApproval->note)
                                            <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $cgmApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                        @endif
                                        @if($isAE)
                                            {{-- <button class="btn btn-revise" type="button" onclick="window.location.href='{{ route('revise_ucn', ['id' => $ucn->id]) }}'">
                                                <i class="fas fa-edit"></i> Revise
                                            </button> --}}
                                            <button class="btn btn-revise revise-td-ram" 
                                            type="button" 
                                            data-url="{{ route('revise_ucn', ['id' => $ucn->id]) }}">
                                            <i class="fas fa-edit"></i> Revise
                                            </button>
                                        @endif
                                    </div>
                                    @else
                                        {{-- <button class="btn btn-tindakan" type="button" onclick="openActionModalUCN('{{ $ucn->id }}', 'CGM')">
                                            <i class="fas fa-cogs me-1"></i>Tindakan
                                        </button> --}}
                                        <button class="btn btn-tindakan cgm-action-btn" 
                                        type="button" 
                                        data-ucn-id="{{ $ucn->id }}" 
                                        data-action-type="CGM">
                                        <i class="fas fa-cogs me-1"></i>Tindakan
                                      </button>
                                        {{-- woik --}}
                                    @endif
                                @else
                                    {{-- Badge status untuk user tanpa role CGM atau SM belum approved --}}
                                    @if($cgmApproval)
                                        @if($cgmApproval->status == 'Approved')
                                            <span class="badge badge-approved">Disetujui</span>
                                            @if($cgmApproval->note)
                                            {{-- note pada disetujui td SM --}}
                                            <button class="btn btn-note" type="button" 
                                            data-bs-toggle="modal"
                                            data-bs-target="#noteModal-{{ $cgmApproval->id }}">
                                                <i class="fas fa-sticky-note"></i> See note
                                            </button>
                                            @endif
                                        @elseif($cgmApproval->status == 'Rejected')
                                            <div class="approval-action-stack">
                                                <span class="badge badge-rejected">Ditolak</span>
                                                @if($cgmApproval && $cgmApproval->note)
                                                    <button class="btn btn-note" type="button" data-bs-toggle="modal" data-bs-target="#noteModal-{{ $cgmApproval->id }}">
                                                        <i class="fas fa-sticky-note"></i> See note
                                                    </button>
                                                @endif
                                                @if($isAE)
                                                    {{-- <button class="btn btn-revise" type="button" onclick="window.location.href='{{ route('revise_ucn', ['id' => $ucn->id]) }}'">
                                                        <i class="fas fa-edit"></i> Revise
                                                    </button> --}}
                                                    <button class="btn btn-revise revise-td-ram" 
                                                    type="button" 
                                                    data-url="{{ route('revise_ucn', ['id' => $ucn->id]) }}">
                                                    <i class="fas fa-edit"></i> Revise
                                                    </button>
                                                @endif
                                            </div>
                                        @elseif($cgmApproval->status == 'Submitted')
                                            <span class="badge bg-info">Diajukan</span>
                                        @else
                                            <span class="badge badge-waiting">Menunggu</span>
                                        @endif
                                    @else
                                        <span class="badge badge-waiting">Menunggu</span>
                                    @endif
                                @endif
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff;">
                                {{ $users_by_role['AE'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff;">
                                {{ $users_by_role['AS'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff;">
                                {{ $users_by_role['RAM'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff;">
                                {{ $users_by_role['PE'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff;">
                                {{ $users_by_role['SM'] ?? 'N/A' }}
                            </td>
                            <td style="text-align: center; font-size: 11px; color: #495057; word-break: break-all; background-color: #fff;">
                                {{ $users_by_role['CGM'] ?? 'N/A' }}
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff;">AE</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff;">AS</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff;">RAM</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff;">PE</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff;">SM</td>
                            <td style="text-align: center; font-size: 12px; color: #6c757d; background-color: #fff;">CGM</td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="6" style="text-align: center; color: #6c757d; padding: 40px; background-color: #fff;">
                                <i class="fas fa-info-circle me-2"></i>Tidak ada data approval status
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    {{-- ========== tampilan approval status --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}
    {{-- ==== --}}   
</div>

<!-- Modal Tindakan Approval UCN -->
<div class="modal fade" id="actionApprovalModalUCN" tabindex="-1" aria-labelledby="actionApprovalModalUCNLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="actionApprovalFormUCN" method="POST">
        @csrf
        <input type="hidden" name="ucn_id" id="modal_ucn_id">
        <input type="hidden" name="role" id="modal_ucn_role">
        <div class="modal-header">
          <h5 class="modal-title" id="actionApprovalModalUCNLabel">Tindakan Approval</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="modal_ucn_note" class="form-label">Catatan</label>
            <input type="text" name="note" id="modal_ucn_note" class="form-control" placeholder="Catatan (wajib jika reject)" style="font-size: 12px;">
          </div>
        </div>
        <div class="d-flex justify-content-center align-items-center" style="padding-right: 10px; padding-bottom: 20px; padding-left: 10px; gap: 10%;">
          {{-- <button type="button" class="btn btn-success" style="width: 35%;" onclick="submitActionApprovalUCN('approve')">
            <i class="fas fa-check me-1"></i>Approve
          </button>
          <button type="button" class="btn btn-danger" style="width: 35%;" onclick="submitActionApprovalUCN('reject')">
            <i class="fas fa-times me-1"></i>Reject
          </button> --}}
          <button type="button" id="btnApprove approve-btn" class="btn btn-success" style="width: 35%;"> 
            <i class="fas fa-check me-1"></i>Approve
          </button>
          <button type="button" id="btnReject reject-btn" class="btn btn-danger" style="width: 35%;"> 
            <i class="fas fa-times me-1"></i>Reject
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Modal Warning untuk Note kosong saat Reject -->
<div class="modal fade" id="noteWarningModalUCN" tabindex="-1" aria-labelledby="noteWarningModalUCNLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="noteWarningModalUCNLabel">Peringatan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Catatan tidak boleh kosong saat melakukan <b>Reject</b>.<br>Silakan isi alasan penolakan pada kolom catatan.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

{{-- Modal untuk note approval --}}
@foreach($ucn_approvals as $approval)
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

<script>
function openActionModalUCN(ucnId, role) {
    document.getElementById('modal_ucn_id').value = ucnId;
    document.getElementById('modal_ucn_role').value = role;
    document.getElementById('modal_ucn_note').value = '';
    var modal = new bootstrap.Modal(document.getElementById('actionApprovalModalUCN'));
    modal.show();
}

function submitActionApprovalUCN(actionType) {
    var form = document.getElementById('actionApprovalFormUCN');
    var noteInput = document.getElementById('modal_ucn_note');
    var ucnId = document.getElementById('modal_ucn_id').value;
    var role = document.getElementById('modal_ucn_role').value;
    var actionUrl = '';
    if (actionType === 'approve') {
        actionUrl = "{{ route('ucn.approval.approve') }}";
    } else {
        actionUrl = "{{ route('ucn.approval.reject') }}";
        if (!noteInput.value.trim()) {
            var modal = new bootstrap.Modal(document.getElementById('noteWarningModalUCN'));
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
            const id = this.getAttribute('data-ucn-id');
            const action = this.getAttribute('data-action-type');
            openActionModalUCN(id, action);
        });
    });
    });

    // tindakan   PE
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ram-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-ucn-id');
            const action = this.getAttribute('data-action-type');
            openActionModalUCN(id, action);
        });
    });
    });

    // tindakan SM
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.sm-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-ucn-id');
            const action = this.getAttribute('data-action-type');
            openActionModalUCN(id, action);
        });
    });
    });

    // tindakan PE
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.pe-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-ucn-id');
            const action = this.getAttribute('data-action-type');
            openActionModalUCN(id, action);
        });
    });
    });


    // tindakan CGM
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.cgm-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-ucn-id');
            const action = this.getAttribute('data-action-type');
            openActionModalUCN(id, action);
        });
    });
    });

    // button revise di td RAM
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.revise-td-ram').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const url = this.getAttribute('data-url');
            window.location.href = url;
        });
    });
   });



   document.getElementById('approve-btn').addEventListener('click', function() {
              submitActionApprovalUCN('approve');
            });
          
   document.getElementById('reject-btn').addEventListener('click', function() {
              submitActionApprovalUCN('reject');
            });



</script>
@endpush 

