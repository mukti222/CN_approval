@extends('master')
@section('content')
<style>
    .monitor-upcn-container {
        background: #f7fafc;
        border-radius: 16px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.07);
        padding: 18px 6px 12px 6px;
        margin-top: 24px;
        margin-bottom: 24px;
    }
    .monitor-upcn-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2d5fa4;
        margin-bottom: 0.7rem;
        letter-spacing: 0.5px;
        text-shadow: 0 2px 8px #e3f2fd;
        text-align: center;
    }
    .monitor-upcn-table {
        border-radius: 8px;
        overflow: unset;
        /* box-shadow: 0 2px 8px rgba(44, 62, 80, 0.07); */
        /* background: #fff; */
        margin-bottom: 0;
        font-size: 12px;
        min-width: 1200px; /* Atur sesuai jumlah kolom */
    }
    .monitor-upcn-table th, .monitor-upcn-table td {
        vertical-align: middle;
        text-align: center;
        padding: 4px 4px;
        font-size: 12px;
        border: none;
        height: 28px;
        white-space: nowrap;
    }
    .monitor-upcn-table thead th {
        background: linear-gradient(90deg, #b8ddfc 0%, #a7d4fc 100%);
        color: #2d5fa4;
        font-weight: bold;
        border: none;
        letter-spacing: 0.5px;
        font-size: 12px;
        padding: 6px 4px;
    }
    .monitor-upcn-table tbody tr {
        transition: background 0.2s;
    }
    .monitor-upcn-table tbody tr:hover {
        background: #eaf6fb;
    }
    .monitor-upcn-table td {
        border-bottom: 1px solid #e9ecef;
    }
    .monitor-upcn-table tr:last-child td {
        border-bottom: none;
    }
    .monitor-upcn-empty {
        color: #b0b0b0;
        font-style: italic;
        font-size: 0.95rem;
        padding: 16px 0;
    }
    .monitor-upcn-footer {
        margin-top: 10px;
        text-align: center;
        color: #6c757d;
        font-size: 0.9rem;
    }

    /* Custom scrollbar hanya untuk tabel */
    .dataTables_wrapper {
        padding: 0 8px;
    }
    
    /* Scrollbar hanya untuk tabel, bukan untuk filter/pagination */
    .dataTables_scrollBody {
        overflow-x: auto !important;
        scrollbar-width: thin;
        scrollbar-color: #aad0ff #f7fafc;
    }
    .dataTables_scrollBody::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .dataTables_scrollBody::-webkit-scrollbar-thumb {
        background: #b2c7f7;
        border-radius: 6px;
    }
    .dataTables_scrollBody::-webkit-scrollbar-track {
        background: #f7fafc;
        border-radius: 6px;
    }
    
    @media (max-width: 991px) {
        .monitor-upcn-title {
            font-size: 1rem;
        }
        .monitor-upcn-table th, .monitor-upcn-table td {
            font-size: 10px;
            padding: 3px 2px;
        }
        .monitor-upcn-container {
            padding: 6px 1px 6px 1px;
        }
        .dataTables_scrollBody::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
    }

    /* DataTables Custom Styling */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_processing,
    .dataTables_wrapper .dataTables_paginate {
        font-size: 12px;
        padding: 8px 0;
        color: #2d5fa4;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.3em 0.8em;
        border-radius: 4px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(90deg, #b8ddfc 0%, #a7d4fc 100%);
        border: none;
        color: #2d5fa4 !important;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #eaf6fb;
        border: 1px solid #b8ddfc;
    }

    div.dataTables_scrollHeadInner table {
        margin-bottom: 0 !important;
    }

    /* Border radius hanya di thead atas kiri-kanan */
    .monitor-upcn-table thead th:first-child {
        border-top-left-radius: 8px;
    }
    .monitor-upcn-table thead th:last-child {
        border-top-right-radius: 8px;
    }
    .monitor-upcn-table thead th {
        overflow: hidden;
    }
    .monitor-upcn-table tbody tr:first-child td:first-child {
        border-top-left-radius: 0 !important;
    }
    .monitor-upcn-table tbody tr:first-child td:last-child {
        border-top-right-radius: 0 !important;
    }
    .monitor-upcn-table tbody tr:last-child td:first-child {
        border-bottom-left-radius: 8px;
    }
    .monitor-upcn-table tbody tr:last-child td:last-child {
        border-bottom-right-radius: 8px;
    }

    .monitor-upcn-table th.sticky-detail,
    .monitor-upcn-table td.sticky-detail {
        position: sticky;
        right: 0;
        /* background: #fff; */
        z-index: 2;
        box-shadow: -2px 0 6px -2px #b8ddfc;
    }

    .monitor-upcn-table td.sticky-detail {
        position: sticky;
        right: 0;
        background: #fff;
        z-index: 2;
        box-shadow: -2px 0 6px -2px #b8ddfc;
    }
    .monitor-upcn-table th.sticky-detail {
        z-index: 3;
    }

    /* Custom scrollbar untuk tabel agar konsisten dengan DataTables */
    .dataTables_scrollBody {
        overflow-x: auto !important;
        scrollbar-width: thin;
        scrollbar-color: #aad0ff #f7fafc;
    }
    .dataTables_scrollBody::-webkit-scrollbar {
        height: 8px;
        background: #f7fafc;
        border-radius: 10px;
    }
    .dataTables_scrollBody::-webkit-scrollbar-thumb {
        background: #aad0ff;
        border-radius: 10px;
    }
    .dataTables_scrollBody::-webkit-scrollbar-thumb:hover {
        background: #7bb8f7;
    }
    .dataTables_scrollBody::-webkit-scrollbar-track {
        background: #f7fafc;
        border-radius: 10px;
    }

    .table-responsive {
        overflow-x: auto;
        width: 100%;
        border-radius: 10px;
    }
    .table-responsive::-webkit-scrollbar {
        height: 8px;
        background: #f7fafc;
        border-radius: 10px;
    }
    .table-responsive::-webkit-scrollbar-thumb {
        background: #aad0ff;
        border-radius: 10px;
    }
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #7bb8f7;
    }
    .table-responsive {
        scrollbar-width: thin;
        scrollbar-color: #aad0ff #f7fafc;
    }
</style>

<div style="width: 100%; min-height: 800px;">
<div class="container monitor-upcn-container" style="height: auto !important;">
    {{-- ============ breadcrumb --}}
    <div class="breadcrumb-container">
        <style>
            .breadcrumb-container {
                margin-left: 15px;
                display: flex;
                align-items: center;
                padding: 12px 20px;
                background-color: white;
                border-radius: 8px;
                margin-bottom: 20px;
                width: fit-content;
                box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            }
            .breadcrumb-container svg {
                width: 22px;
                height: 22px;
                background-color: #4f46e5;
                padding: 5px;
                border-radius: 50%;
                color: white;
                fill: white;
            }
            .breadcrumb {
                display: flex;
                align-items: center;
                gap: 8px;
                color: #333;
            }
            .breadcrumb span {
                font-weight: bold;
            }
            .breadcrumb .active {
                color: #4f46e5;
            }
            .chevron {
                color: #ccc;
                margin: 0 8px;
                height: 22px;
            }
        </style>
        <div class="breadcrumb" style="margin: 0px !important;">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
            <a href="{{ url('cn/dashboard') }}" style="text-decoration: none; color: inherit;"><span>Home</span></a>
            <span class="chevron">&#8250;</span>
            <span class="active">Monitor UCN</span>
        </div>
    </div>
    {{-- ============ breadcrumb --}}
    <h2 class="monitor-upcn-title">UCN Daftar</h2>
    <div class="table-responsive">
        <table id="myTable" class="monitor-upcn-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Form</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Nama Pelanggan</th>
                        <th>Periode Awal</th>
                        <th>Periode Akhir</th>
                        <th>Penerima Nama</th>
                        <th>Penerima Jabatan</th>
                        <th>Penerima No HP</th>
                        <th>Alasan Pemberian CN</th>
                        <th class="sticky-detail">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ucns as $i => $ucn)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $ucn->no }}</td>
                        <td>{{ $ucn->tanggal_pengajuan }}</td>
                        <td>{{ $ucn->nama_pelanggan }}</td>
                        <td>{{ $ucn->periode_awal }}</td>
                        <td>{{ $ucn->periode_akhir }}</td>
                        <td>{{ $ucn->penerima_nama }}</td>
                        <td>{{ $ucn->penerima_jabatan }}</td>
                        <td>{{ $ucn->penerima_nohp }}</td>
                        <td>{{ $ucn->alasan_pemberian_cn }}</td>
                        <td class="sticky-detail">
                            <a href="{{ route('detail_ucn', ['id' => $ucn->id]) }}" class="btn btn-info btn-sm">Detail</a> 
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="monitor-upcn-empty text-center">Belum ada data</td>
                    </tr>
                    @endforelse
                </tbody>
        </table>
    </div>
</div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#myTable').DataTable({
        pageLength: 10,
        scrollX: true,
        scrollCollapse: true,
        order: [[0, 'asc']],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Tidak ada data yang ditemukan",
            info: "Menampilkan halaman _PAGE_ dari _PAGES_",
            infoEmpty: "Tidak ada data yang tersedia",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });
});
</script>
@endpush
@endsection 