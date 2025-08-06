@extends("master")
@section("content")
<style>
    .table-fixed thead th {
        border-bottom: 3px solid;
        border-image: linear-gradient(90deg, #007bff, #28a745) 1;
        background-color: #fffff;
        font-weight: bold;
        color: #495057;
    }
    .alert { border-radius: 10px; margin-bottom: 20px; }
    .alert-success { background-color: #d4edda; border-color: #c3e6cb; color: #155724; }
    .alert-danger { background-color: #f8d7da; border-color: #f5c6cb; color: #721c24; }
    .table-responsive { scrollbar-width: thin; scrollbar-color: #aad0ff #f7fafc; }
</style>
<div class="container-fluid" style="padding: 30px">
    <div class="row">
        <div class="col-12">
            {{-- breadcrumble revise UPCN --}}
            <div class="breadcrumb-container">
                <style>
                    .breadcrumb-container {
                        display: flex;
                        align-items: center;
                        padding: 16px 24px;
                        background-color: white;
                        border-radius: 8px;
                        margin-bottom: 30px;
                        width: fit-content;
                        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                    }

                    .breadcrumb-container svg {
                        width: 24px;
                        height: 24px;
                        background-color: #4f46e5;
                        padding: 6px;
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
                        height: 24px;
                    }
                </style>
                <div class="breadcrumb" style="margin: 0px !important;">
                  <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                  </svg>
                  <a href="{{ url('cn/dashboard') }}" style="text-decoration: none; color: inherit;"><span>Home</span></a>
                  <span class="chevron">&#8250;</span>
                  <a href="{{ url('cn/monitor-upcn') }}" style="text-decoration: none; color: inherit;"><span>Monitor UPCN</span></a>
                  <span class="chevron">&#8250;</span>
                  <span class="active">Revise UPCN</span>
                </div>
            </div>
            {{-- breadcrumble revise UPCN --}}
            


            {{--  (Tampilan Pesan) --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong> (Validation Error):</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <form id="form1" action="{{ route('update_upcn', ['id' => $upcn->id]) }}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate >
                @csrf
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="flex-grow-1"></div>
                    <div class="title h3 text-center">
                        <h2 style="font-weight: bold; color: #000080;">REVISE FORM USULAN PENCAIRAN CN (UPCN)</h2>
                    </div>
                    <div class="flex-grow-1 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary" style="border-radius: 20px;">
                            <i class="fas fa-arrow-alt-circle-right me-2"></i>
                            SUBMIT
                        </button>
                    </div>
                </div>

                {{-- form input --}}
                <div class="card shadow-sm mb-4 border-left-secondary" style="padding: 10px;">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center" >
                        <h6 class="m-0 font-weight-extra-bold text-primary">
                           REVISE FORM Usulan Pencairan CN (UPCN) 
                        </h6>
                        <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#header">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="collapse show" id="header">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="date" class="form-control" name="tanggal_dibuat" value="{{ $upcn->tanggal_dibuat }}" placeholder="" disabled />
                                        <label>Tanggal Dibuat (Hari Ini)</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <select class="form-select" name="sektor" id="sektor">
                                            <option value="" disabled>Pilih Sektor</option>
                                            @foreach(["Sektor A","Sektor B","Sektor C","Sektor D","Sektor E","Sektor F"] as $sektor)
                                                <option value="{{ $sektor }}" {{ $upcn->sektor == $sektor ? 'selected' : '' }}>{{ $sektor }}</option>
                                            @endforeach
                                        </select>
                                        <label>Sektor</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="nomeroutlet" value="{{ $upcn->nomeroutlet }}" placeholder="Input Catatan Logistik" />
                                        <label>Nomer Outlet</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <select class="form-select" name="namaoutlet" id="namaoutlet">
                                            <option value="" disabled>Pilih Nama Outlet</option>
                                            @foreach(["Outlet A","Outlet B","Outlet C","Outlet D"] as $outlet)
                                                <option value="{{ $outlet }}" {{ $upcn->namaoutlet == $outlet ? 'selected' : '' }}>{{ $outlet }}</option>
                                            @endforeach
                                        </select>
                                        <label>Nama Outlet</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="alamat" id="alamat" value="{{ $upcn->alamat }}" placeholder="Alamat" />
                                        <label>Alamat</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="kota" id="kota" value="{{ $upcn->kota }}" placeholder="Kota" />
                                        <label>Kota</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="telp" id="telp" value="{{ $upcn->telp }}" placeholder="Telp/HP" inputmode="numeric" />
                                        <label>Telp/HP</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="cabang" value="{{ $upcn->cabang }}" readonly />
                                        <label>Cabang</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="namaas" value="{{ $upcn->namaas }}" readonly />
                                        <label>Nama AS</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <select class="form-select" name="namaae" id="namaae">
                                            <option value="" disabled>Pilih Nama AE</option>
                                            @foreach(["Rayon A","Rayon B","Rayon C","Rayon D","Rayon E","Rayon F"] as $ae)
                                                <option value="{{ $ae }}" {{ $upcn->namaae == $ae ? 'selected' : '' }}>{{ $ae }}</option>
                                            @endforeach
                                        </select>
                                        <label>Nama AE/Rayon</label>
                                    </div>
                                    <div style="padding-top: 165px; padding-bottom: 10px;" class="h-[300px] d-block">
                                        Rencana Transfer :
                                    </div>
                                    {{-- <div class="mb-3 d-flex gap-2 form-floating">
                                        <input type="month" class="form-control input-field not-required clickable-month" name="rencanatransfer" value="{{ $upcn->rencanatransfer }}" placeholder="Input Rencana Transfer" />
                                        <label>Bulan/Tahun</label>
                                    </div> --}}
                                    <div class="mb-3 d-flex gap-2 form-floating">
                                        <input type="date" class="form-control input-field not-required clickable-month" name="rencanatransfer" value="{{ $upcn->rencanatransfer }}" placeholder="Input Rencana Transfer" />
                                        <label>Tanggal Rencana Transfer</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                
                {{-- ==================================== TABLE =========================================================== --}}
                <div class="shadow-sm my-4 border-left-secondary p-2" style="border-radius: 10px; background-color: #fff">
                    <h6 class="p-4 m-0 font-weight-extra-bold text-primary">Laporan Sales</h6>
                    <div class="mx-auto bg-white rounded">
                        <div class="table-responsive">
                            <table class="table table-fixed">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 10px; text-align: center;">No</th>
                                        <th scope="col" class="col-3" style="text-align: center">Tgl/ Bulan/ Tahun</th>
                                        <th scope="col" class="col-3" style="text-align: center">Kode Produk</th>
                                        <th scope="col" class="col-3" style="text-align: center">Nama Produk</th>
                                        <th scope="col" class="col-3" style="text-align: center">No Faktur</th>
                                        <th scope="col" class="col-3" style="text-align: center">Unit</th>
                                        <th scope="col" class="col-3" style="text-align: center">Harga Khusus</th>
                                        <th scope="col" class="col-3" style="text-align: center">Total Sales</th>
                                        <th scope="col" class="col-3" style="text-align: center">CN/Unit (Rp)</th>
                                        <th scope="col" class="col-3" style="text-align: center">Total CN (Rp)</th>
                                        <th scope="col" class="col-3" style="text-align: center">Tanggal Lunas</th>
                                        <th scope="col" class="col-1" style="text-align: center">Hapus</th>
                                    </tr>
                                </thead>
                                <tbody id="sales-rows">
                                    @foreach($salesRows as $i => $row)
                                    <tr>
                                        <th scope="row" style="width: 10px">{{ $i+1 }}</th>
                                        <td class="col-3">
                                            <input type="date" class="form-control input-field not-required" name="tanggal_{{ $i+1 }}" value="{{ $row->tanggal }}" placeholder="Input Tanggal Dikirim">
                                        </td>
                                        <td class="col-3">
                                            <input type="text" class="form-control" name="kode_produk_{{ $i+1 }}" value="{{ $row->kode_produk }}" style="width: 150px !important; height: 40px;">
                                        </td>
                                        <td class="col-3">
                                            {{-- bagian ini readonly --}}
                                            <input type="text" class="form-control" name="nama_produk_{{ $i+1 }}" value="{{ $row->nama_produk }}" style="width: 150px !important; height: 40px;" readonly>
                                        </td>
                                        <td class="col-3">
                                            <input type="text" class="form-control" name="no_faktur_{{ $i+1 }}" value="{{ $row->no_faktur }}" style="width: 150px !important; height: 40px;">
                                        </td>
                                        <td class="col-3">
                                         {{-- bagian ini readonly --}}
                                            <input type="text" name="unit_{{ $i+1 }}" class="form-control" value="{{ $row->unit }}" style="background-color: #ffebee; width: 150px !important; height: 40px;" readonly>
                                        </td>
                                        <td class="col-3">
                                        {{-- bagian ini readonly --}}
                                            <input type="text" class="form-control" name="harga_khusus_{{ $i+1 }}" value="{{ $row->harga_khusus }}" style="background-color: #ffebee; width: 150px !important; height: 40px;" readonly>
                                        </td>
                                        <td class="col-3">
                                        {{-- bagian ini readonly --}}
                                            <input type="text" class="form-control" name="total_sales_{{ $i+1 }}" value="{{ $row->total_sales }}" style="background-color: #ffebee; width: 150px !important; height: 40px;" readonly>
                                        </td>
                                        <td class="col-3">
                                        {{-- bagian ini readonly --}}
                                            <input type="text" class="form-control" name="cn_per_unit_{{ $i+1 }}" value="{{ $row->cn_per_unit }}" style="background-color: #ffebee; width: 150px !important; height: 40px;" readonly>
                                        </td>
                                        <td class="col-3">
                                        {{-- bagian ini readonly --}}
                                            <input type="text" class="form-control" name="total_cn_{{ $i+1 }}" value="{{ $row->total_cn }}" style="background-color: #ffebee; width: 150px !important; height: 40px;" readonly>
                                        </td>
                                        <td class="col-3">
                                            <input type="date" class="form-control input-field not-required" name="tanggal_lunas_{{ $i+1 }}" value="{{ $row->tanggal_lunas }}" placeholder="Input Tanggal Dikirim">
                                        </td>
                                        <td class="col-1" style="text-align: center;">
                                            <button type="button" class="btn btn-danger btn-sm delete-row-btn">Hapus</button>
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr class="total-row">
                                        <td colspan="6"></td>
                                        <th style="text-align: center;">TOTAL</th>
                                        <th id="total-total_sales" style="text-align: center;">0</th>
                                        <th id="total-cn_per_unit" style="text-align: center;">0</th>
                                        <th id="total-total_cn" style="text-align: center;">0</th>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="add-input-btn">
                                        <td colspan="12">
                                            <button type="button" class="btn btn-primary" style="border-radius: 20px;" id="addRowButton">
                                                <i class="fas fa-plus me-2"></i>
                                                Tambah Row
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                {{-- form CATATAN PENTING --}}
                <div class="card shadow-sm mb-4 border-left-secondary">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">CATATAN PENTING</h6>
                        <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#formcatatanpenting">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="collapse show" id="formcatatanpenting">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <h5 class="mb-3">PENERIMA</h5>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="penerima_nama" id="penerima_nama" value="{{ $upcn->penerima_nama }}" placeholder="Input Nama" />
                                        <label>Nama</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="penerima_bank" id="penerima_bank" value="{{ $upcn->penerima_bank }}" placeholder="Input Bank" />
                                        <label>Bank</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="penerima_norek" id="penerima_norek" value="{{ $upcn->penerima_norek }}" placeholder="Input No Rek" />
                                        <label>No Rek</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="penerima_jabatan" id="penerima_jabatan" value="{{ $upcn->penerima_jabatan }}" placeholder="Input Jabatan" />
                                        <label>Jabatan</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="penerima_nohp" id="penerima_nohp" value="{{ $upcn->penerima_nohp }}" placeholder="Input No. HP/Telp" />
                                        <label>No. HP/Telp</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" name="penerima_nominal_cn" id="penerima_nominal_cn" value="{{ $upcn->penerima_nominal_cn }}" placeholder="Input Nominal CN" />
                                        <label>Nominal CN</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>












{{-- date picker logic month --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const monthInputs = document.querySelectorAll('.clickable-month');

        monthInputs.forEach(function (input) {
            input.addEventListener('click', function () {
                this.showPicker(); // Menampilkan date picker
            });
        });
    });
</script>
<script>
    // Logika add row, hapus row, dan update row number sama seperti form_pencairancn.blade.php
    function calculateTotals() {
        let totalSales = 0;
        let totalCnPerUnit = 0;
        let totalTotalCn = 0;
        document.querySelectorAll('input[name^="total_sales_"]').forEach(input => {
            let val = parseFloat(input.value.replace(/,/g, ''));
            if (!isNaN(val)) totalSales += val;
        });
        document.querySelectorAll('input[name^="cn_per_unit_"]').forEach(input => {
            let val = parseFloat(input.value.replace(/,/g, ''));
            if (!isNaN(val)) totalCnPerUnit += val;
        });
        document.querySelectorAll('input[name^="total_cn_"]').forEach(input => {
            let val = parseFloat(input.value.replace(/,/g, ''));
            if (!isNaN(val)) totalTotalCn += val;
        });
        document.getElementById('total-total_sales').textContent = totalSales.toLocaleString('id-ID');
        document.getElementById('total-cn_per_unit').textContent = totalCnPerUnit.toLocaleString('id-ID');
        document.getElementById('total-total_cn').textContent = totalTotalCn.toLocaleString('id-ID');
    }

    function updateDeleteRowButtons() {
        const rows = document.querySelectorAll('#sales-rows tr');
        const deleteButtons = document.querySelectorAll('.delete-row-btn');
        let rowCount = 0;
        rows.forEach(row => {
            if (row.querySelector('.delete-row-btn')) rowCount++;
        });
        deleteButtons.forEach(btn => {
            btn.disabled = rowCount <= 1;
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        function updateRowNumbers() {
            const rows = document.querySelectorAll('#sales-rows tr');
            let number = 1;
            rows.forEach(row => {
                if (row.querySelector('.delete-row-btn')) {
                    const noCell = row.querySelector('th[scope="row"]');
                    if (noCell) {
                        noCell.textContent = number;
                        number++;
                    }
                }
            });
        }
        function reindexRowNames() {
            const rows = document.querySelectorAll('#sales-rows tr');
            let idx = 1;
            rows.forEach(row => {
                if (row.querySelector('.delete-row-btn')) {
                    // Update semua input/select di baris ini
                    row.querySelectorAll('input, select').forEach(input => {
                        // Ganti _[angka lama] dengan _[idx]
                        input.name = input.name.replace(/_\d+$/, '_' + idx);
                    });
                    idx++;
                }
            });
        }
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('delete-row-btn')) {
                const row = e.target.closest('tr');
                if(row) row.remove();
                updateRowNumbers();
                reindexRowNames();
                calculateTotals(); // Update totals after deleting a row
                updateDeleteRowButtons();
            }
        });
        calculateTotals(); // Initial calculation
        document.getElementById('sales-rows').addEventListener('input', function(e) {
            if (e.target && (e.target.name.startsWith('total_sales_') || e.target.name.startsWith('cn_per_unit_') || e.target.name.startsWith('total_cn_'))) {
                calculateTotals();
            }
        });
        document.getElementById('sales-rows').addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('delete-row-btn')) {
                setTimeout(calculateTotals, 50);
                updateDeleteRowButtons();
            }
        });

        
        const addRowButton = document.getElementById('addRowButton');
        if (addRowButton) {
            addRowButton.addEventListener('click', function () {
                const tbody = document.getElementById('sales-rows');
                const totalRow = tbody.querySelector('.total-row');
                const rowCount = tbody.querySelectorAll('tr').length - 2;
                const newRow = `
                <tr class=\"new-row\" style=\"opacity: 0; transform: translateY(-20px); transition: all 0.5s ease-in-out;\">
                    <th scope=\"row\" style=\"width: 10px\">${rowCount + 1}</th>
                    <td class=\"col-3\"><input type=\"date\" class=\"form-control input-field not-required\" name=\"tanggal_${rowCount + 1}\" value=\"\" placeholder=\"Input Tanggal Dikirim\"></td>
                    <td class=\"col-3\"><input type=\"text\" class=\"form-control\" name=\"kode_produk_${rowCount + 1}\" value=\"\" style=\"width: 150px !important; height: 40px;\"></td>
                    <td class=\"col-3\"><input type=\"text\" class=\"form-control\" name=\"nama_produk_${rowCount + 1}\" value=\"\" style=\"width: 150px !important; height: 40px;\" readonly></td>
                    <td class=\"col-3\"><input type=\"text\" class=\"form-control\" name=\"no_faktur_${rowCount + 1}\" value=\"\" style=\"width: 150px !important; height: 40px;\"></td>
                    <td class=\"col-3\"><input type=\"text\" name=\"unit_${rowCount + 1}\" class=\"form-control\" value=\"\" style=\"background-color: #ffebee; width: 150px !important; height: 40px;\" readonly></td>
                    <td class=\"col-3\"><input type=\"text\" class=\"form-control\" name=\"harga_khusus_${rowCount + 1}\" value=\"\" style=\"background-color: #ffebee; width: 150px !important; height: 40px;\" readonly></td>
                    <td class=\"col-3\"><input type=\"text\" class=\"form-control\" name=\"total_sales_${rowCount + 1}\" value=\"\" style=\"background-color: #ffebee; width: 150px !important; height: 40px;\" readonly></td>
                    <td class=\"col-3\"><input type=\"text\" class=\"form-control\" name=\"cn_per_unit_${rowCount + 1}\" value=\"\" style=\"background-color: #ffebee; width: 150px !important; height: 40px;\" readonly></td>
                    <td class=\"col-3\"><input type=\"text\" class=\"form-control\" name=\"total_cn_${rowCount + 1}\" value=\"\" style=\"background-color: #ffebee; width: 150px !important; height: 40px;\" readonly></td>
                    <td class=\"col-3\"><input type=\"date\" class=\"form-control input-field not-required\" name=\"tanggal_lunas_${rowCount + 1}\" value=\"\" placeholder=\"Input Tanggal Dikirim\"></td>
                    <td class=\"col-1\" style=\"text-align: center;\"><button type=\"button\" class=\"btn btn-danger btn-sm delete-row-btn\">Hapus</button></td>
                </tr>
                `;
                totalRow.insertAdjacentHTML('beforebegin', newRow);
                setTimeout(() => {
                    const newRowElement = tbody.querySelector('.new-row');
                    if (newRowElement) {
                        newRowElement.style.opacity = '1';
                        newRowElement.style.transform = 'translateY(0)';
                        setTimeout(() => {
                            newRowElement.classList.remove('new-row');
                        }, 500);
                    }
                }, 10);
                setTimeout(() => { updateRowNumbers(); reindexRowNames(); calculateTotals(); updateDeleteRowButtons(); }, 20);
            });
        }
    });
</script>
@endsection

