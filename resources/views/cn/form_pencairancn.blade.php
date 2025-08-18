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
    
    .alert {
        border-radius: 10px;
        margin-bottom: 20px;
    }
    
    .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
    }
    
    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
    }
    .table-responsive {
        scrollbar-width: thin; /* Firefox */
        scrollbar-color: #aad0ff #f7fafc; /* Firefox */
    }
</style>
    <div class="container-fluid" style="padding: 30px">
        <div class="row">
            <div class="col-12">
                {{-- メッセージ表示/メッセージひょうじ (Tampilan Pesan) --}}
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
                        <strong>(Validation Error):</strong>
                        {{-- <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul> --}}
                        Data tidak berhasil diinput
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="form1" action="{{ route('store_upcn') }}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate >
                    @csrf
                        {{-- breadcrumb form pencairan cn --}}
                                            <div class="breadcrumb-container">
                                                <style>
                                                    .breadcrumb-container {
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
                                                    <span class="active">Buat UPCN</span>
                                                </div>
                                            </div>
                                            {{-- breadcrumb form pencairan cn --}}
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="flex-grow-1"></div>
                        <div class="title h3 text-center">
                            <h2 style="font-weight: bold; color: #000080;">FORM USULAN PENCAIRAN CN (UPCN)</h2>
                        </div>
                        <div class="flex-grow-1 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary" style="border-radius: 20px;">
                                <i class="fas fa-arrow-alt-circle-right me-2"></i>
                                SUBMIT
                            </button>
                        </div>
                    </div>

                    {{-- form input --}}
                    <div class="card shadow-sm mb-4 border-left-secondary">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center" >
                            <h6 class="m-0 font-weight-extra-bold text-primary">
                               FORM Usulan Pencairan CN (UPCN) 													
                            </h6>
                            <button
                                class="btn btn-link"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#header"
                            >
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                        <div class="collapse show" id="header">
                            <div class="card-body">
                                <div class="row g-3">

                                {{-- ===========================================================  BAGIAN KIRI =========================================================== --}}
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="date" class="form-control" name="tanggal_dibuat" value="{{ date('Y-m-d') }}" placeholder="" disabled />
                                            <label>Tanggal Dibuat (Hari Ini)</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="sektor" id="sektor">
                                                <option value="" selected disabled>Pilih Sektor</option>
                                                <option value="Sektor A">Sektor A</option>
                                                <option value="Sektor B">Sektor B</option>
                                                <option value="Sektor C">Sektor C</option>
                                                <option value="Sektor D">Sektor D</option>
                                                <option value="Sektor E">Sektor E</option>
                                                <option value="Sektor F">Sektor F</option>
                                            </select>
                                            <label>Sektor</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="nomeroutlet" value="" placeholder="Input Catatan Logistik" />
                                            <label>Nomer Outlet</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="namaoutlet" id="namaoutlet">
                                                <option value="" selected disabled>Pilih Nama Outlet</option>
                                                <option value="Outlet A">Outlet A</option>
                                                <option value="Outlet B">Outlet B</option>
                                                <option value="Outlet C">Outlet C</option>
                                                <option value="Outlet D">Outlet D</option>
                                            </select>
                                            <label>Nama Outlet</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="alamat" id="alamat" placeholder="Alamat" />
                                            <label>Alamat</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="kota" id="kota" placeholder="Kota" />
                                            <label>Kota</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="telp" id="telp" placeholder="Telp/HP" inputmode="numeric" />
                                            <label>Telp/HP</label>
                                        </div>
                                    </div>
                            {{-- ===========================================================  BAGIAN KIRI =========================================================== --}}
                            {{-- ===========================================================  BAGIAN KANAN =========================================================== --}}
                                    <div class="col-md-6">
                                        {{-- form A --}}
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="cabang" value="____dependent____" readonly />
                                            <label>Cabang</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="namaas" value="____dependent____" readonly />
                                            <label>Nama AS</label>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="namaae" id="namaae">
                                                <option value="" selected disabled>Pilih Nama AE</option>
                                                <option value="Rayon A">Rayon A</option>
                                                <option value="Rayon B">Rayon B</option>
                                                <option value="Rayon C">Rayon C</option>
                                                <option value="Rayon D">Rayon D</option>
                                                <option value="Rayon E">Rayon E</option>
                                                <option value="Rayon F">Rayon F</option>
                                            </select>
                                            <label>Nama AE/Rayon</label>
                                        </div>

                                        {{-- Spacer /空白/ kuuhaku --}}
                                        <div style="padding-top: 165px; padding-bottom: 10px;" class="h-[300px] d-block">
                                            Rencana Transfer :
                                        </div>

                                        {{-- form B --}}
                                        {{-- <div class="mb-3 d-flex gap-2 form-floating">
                                            <input type="month" class="form-control input-field not-required clickable-month" name="rencanatransfer" value="" placeholder="Input Rencana Transfer" />
                                            <label>Bulan/Tahun</label>
                                        </div> --}}

                                        <div class="mb-3 d-flex gap-2 form-floating">
                                            <input type="date" class="form-control input-field not-required clickable-month" name="rencanatransfer" value="" placeholder="Input Rencana Transfer" />
                                            <label>Tanggal Rencana Transfer</label>
                                        </div>
                                    </div>
                                        {{-- ===========================================================  BAGIAN KANAN =========================================================== --}}
                                </div>
                                {{-- input bagian penerima --}}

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
                                            {{-- Kolom No --}}
                                            <th scope="col" style="width: 10px; text-align: center;">No</th>
                                            {{-- Kolom Tgl/ Bulan/ Tahun --}}
                                            <th scope="col" class="col-3" style="text-align: center">Tgl/ Bulan/ Tahun</th>
                                            {{-- Kolom Kode Produk --}}
                                            <th scope="col" class="col-3" style="text-align: center">Kode Produk</th>
                                            {{-- Kolom Nama Produk --}}
                                            <th scope="col" class="col-3" style="text-align: center">Nama Produk</th>
                                            {{-- Kolom No Faktur --}}
                                            <th scope="col" class="col-3" style="text-align: center">No Faktur</th>
                                            {{-- Kolom Unit --}}
                                            <th scope="col" class="col-3" style="text-align: center">Unit</th>
                                            {{-- Kolom Harga Khusus --}}
                                            <th scope="col" class="col-3" style="text-align: center">Harga Khusus</th>
                                            {{-- Kolom Total Sales --}}
                                            <th scope="col" class="col-3" style="text-align: center">Total Sales</th>
                                            {{-- Kolom CN/Unit (Rp) --}}
                                            <th scope="col" class="col-3" style="text-align: center">CN/Unit (Rp)</th>
                                            {{-- Kolom Total CN (Rp) --}}
                                            <th scope="col" class="col-3" style="text-align: center">Total CN (Rp)</th>
                                            {{-- Kolom Tanggal Lunas --}}
                                            <th scope="col" class="col-3" style="text-align: center">Tanggal Lunas</th>
                                            {{-- Kolom Hapus --}}
                                            <th scope="col" class="col-1" style="text-align: center">Hapus</th>
                                        </tr>
                                    </thead>

                                    {{-- body --}}
                                    <tbody>
                                        {{-- row 1 --}}
                                        <tr>
                                            {{-- No --}}
                                            {{-- kolom No --}}
                                            <th scope="row" style="width: 10px">1</th>
                                            {{-- kolom Tgl/ Bulan/ Tahun --}}
                                            <td class="col-3">
                                                <input type="date" class="form-control input-field not-required" name="tanggal_1" value="" placeholder="Input Tanggal Dikirim">
                                            </td>
                                            {{-- kolom Kode Produk --}}
                                            <td class="col-3">
                                                <select class="form-select" name="kode_produk_1" style="width: 150px !important; height: 40px;">
                                                    <option value="" selected disabled>Pilih Kode Produk</option>
                                                    <option value="P001">Produk 1</option>
                                                    <option value="P002">Produk 2</option>
                                                    <option value="P003">Produk 3</option>
                                                </select>
                                            </td>
                                            {{-- kolom Nama Produk --}}
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="DUMMY_NAMA_PRODUK" style="width: 150px !important; height: 40px; background-color: #ffebee;">
                                                <input type="hidden" name="nama_produk_1" value="DUMMY_NAMA_PRODUK">
                                            </td>
                                            {{-- kolom No Faktur --}}
                                            <td class="col-3">
                                                <select class="form-select" name="no_faktur_1" style="width: 150px !important; height: 40px;">
                                                    <option value="" selected disabled>Pilih No Faktur</option>
                                                    <option value="F001">Faktur 1</option>
                                                    <option value="F002">Faktur 2</option>
                                                    <option value="F003">Faktur 3</option>
                                                </select>
                                            </td>
                                            {{-- kolom Unit --}}
                                            <td class="col-3">
                                                <input type="" name="unit_1" class="form-control" value="666" 
                                                readonly
                                                style="background-color: #ffebee; 
                                                width: 150px !important; 
                                                height: 40px;">
                                            </td>
                                            {{-- kolom Harga Khusus --}}
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="0" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                                            </td>
                                            <input type="hidden" name="harga_khusus_1" value="0">
                                            {{-- kolom Total Sales --}}
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="0" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                                            </td>
                                            <input type="hidden" name="total_sales_1" value="0">
                                            {{-- kolom CN/Unit (Rp) --}}
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="99" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                                            </td>
                                            <input type="hidden" name="cn_unit_1" value="99">
                                            {{-- kolom Total CN (Rp) --}}
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="0" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                                            </td>
                                            <input type="hidden" name="total_cn_1" value="0">

                                            <input type="hidden" name="tanggal_lunas_1" value="">
                                            {{-- kolom Tanggal Lunas --}}
                                            <td class="col-3">
                                                <input type="date" class="form-control input-field not-required" name="tanggal_lunas_1" value="" placeholder="Input Tanggal Dikirim">
                                            </td>
                                            {{-- kolom Hapus --}}
                                            <td class="col-1" style="text-align: center;">
                                                <button type="button" class="btn btn-danger btn-sm delete-row-btn">Hapus</button>
                                            </td>
                                        </tr>
                                        <tr class="total-row">
                                            <td colspan="6"></td>
                                            <th style="text-align: center;">TOTAL</th>    
                                            <th id="total-total_sales" style="text-align: center;">0</th>
                                            <th id="total-cn_unit" style="text-align: center;">0</th>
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
                    {{-- ===========================================================  BAGIAN TABLE =========================================================== --}}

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
                                    {{-- <div class="col-md-6">
                                        <h5 class="mb-3">PENERIMA</h5>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_nama" id="penerima_nama" value="" placeholder="Input Nama" />
                                            <label>Nama</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_bank" id="penerima_bank" value="" placeholder="Input Bank" />
                                            <label>Bank</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_norek" id="penerima_norek" value="" placeholder="Input No Rek" />
                                            <label>No Rek</label>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_jabatan" id="penerima_jabatan" placeholder="Input Jabatan" />
                                            <label>Jabatan</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_nohp" id="penerima_nohp" placeholder="Input No. HP/Telp" />
                                            <label>No. HP/Telp</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_nominal_cn" id="penerima_nominal_cn" placeholder="Input Nominal CN" />
                                            <label>Nominal CN</label>
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                        <h5 class="mb-3">PENERIMA</h5>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_nama" id="penerima_nama" value="" placeholder="Input Nama" />
                                            <label>Nama</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_bank" id="penerima_bank" value="" placeholder="Input Bank" />
                                            <label>Bank</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_norek" id="penerima_norek" value="" placeholder="Input No Rek" />
                                            <label>No Rek</label>
                                        </div>
    
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_jabatan" id="penerima_jabatan" placeholder="Input Jabatan" />
                                            <label>Jabatan</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_nohp" id="penerima_nohp" placeholder="Input No. HP/Telp" />
                                            <label>No. HP/Telp</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_nominal_cn" id="penerima_nominal_cn" placeholder="Input Nominal CN" />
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




    {{-- <script nonce="test">
        $('#billto').on('change', function () {
            billtop();
        });

        function billtop() {
            const idnya = $('#billto').val();

            $.ajax({
                url: 'test',
                method: 'GET',
                dataType: 'json',
                success: (response) => {
                    const selectTop = $('#top');

                    if (response.name) {
                        const option = $('<option>', {
                            value: response.top_id,
                            text: response.name,
                            selected: true,
                        });
                        selectTop.append(option);
                    }
                },
                error: (xhr, status, error) => {
                    $.alert(
                        'Terjadi kesalahan, silahkan hubungi IT terkait web.',
                    );
                },
            });
        }
    </script> --}}

{{-- menambah row --}}
    <script>
        //============ {{-- date picker logic month --}}
           document.addEventListener('DOMContentLoaded', function () {
               const monthInputs = document.querySelectorAll('.clickable-month');
       
               monthInputs.forEach(function (input) {
                   input.addEventListener('click', function () {
                       this.showPicker(); // Menampilkan date picker
                   });
               });
           });
        //============ {{-- date picker logic month --}}

        // ===========================================update row number===========================================
                function updateRowNumbers() {
                // Ambil semua row input (exclude total-row dan add-input-btn)
                const rows = document.querySelectorAll('tbody tr');
                let number = 1;
                rows.forEach(row => {
                    // Cek jika row ini adalah row input (ada tombol hapus)
                    if (row.querySelector('.delete-row-btn')) {
                        const noCell = row.querySelector('th[scope="row"]');
                        if (noCell) {
                            noCell.textContent = number;
                            number++;
                        }
                    }
                });
            }
            document.addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('delete-row-btn')) {
                    // Hapus baris (tr) tempat tombol ini berada
                    const row = e.target.closest('tr');
                    if(row) row.remove();
                    updateRowNumbers(); // update nomor urut setelah hapus
                }
            });
            // Panggil updateRowNumbers juga setelah menambah row
            const addRowButton = document.getElementById('addRowButton');
            if (addRowButton) {
                addRowButton.addEventListener('click', function () {
                    setTimeout(() => {
                        updateRowNumbers();
                    }, 20);
                });
            }
        // ===========================================update row number===========================================

        // {{-- Auto-hide alert messages / アラートメッセージの自動非表示 --}}
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide success and error alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    if (alert && alert.parentNode) {
                        alert.style.transition = 'opacity 0.5s ease-out';
                        alert.style.opacity = '0';
                        setTimeout(function() {
                            if (alert.parentNode) {
                                alert.parentNode.removeChild(alert);
                            }
                        }, 500);
                    }
                }, 5000); // 5 seconds
            });
        });
        
        document.getElementById('addRowButton').addEventListener('click', function () {
            // Ambil tbody
            const tbody = document.querySelector('tbody');

            // Cari row total
            const totalRow = tbody.querySelector('.total-row');

            // Hitung jumlah row yang sudah ada (kurangi 1 untuk row total)
            const rowCount = tbody.getElementsByTagName('tr').length - 2;

            // Buat row baru
            const newRow = `
       <tr class="new-row" style="opacity: 0; transform: translateY(-20px); transition: all 0.5s ease-in-out;">
        <th scope="row" style="width: 10px">
            ${rowCount + 1}
        </th>
        <td class="col-3">
            <input type="date" class="form-control input-field not-required" name="tanggal_${rowCount + 1}" value="" placeholder="Input Tanggal Dikirim">
        </td>
        <td class="col-3">
            <select class="form-select" name="kode_produk_${rowCount + 1}" style="width: 150px !important; height: 40px;">
                <option value="" selected disabled>Pilih Kode Produk</option>
                <option value="P001">Produk 1</option>
                <option value="P002">Produk 2</option>
                <option value="P003">Produk 3</option>
            </select>
        </td>
        <td class="col-3">
            <input type="text" class="form-control" disabled value="DUMMY_NAMA_PRODUK" style="width: 150px !important; height: 40px; background-color: #ffebee;">
            <input type="hidden" name="nama_produk_${rowCount + 1}" value="DUMMY_NAMA_PRODUK">
        </td>
        <td class="col-3">
            <select class="form-select" name="no_faktur_${rowCount + 1}" style="width: 150px !important; height: 40px;">
                <option value="" selected disabled>Pilih No Faktur</option>
                <option value="F001">Faktur 1</option>
                <option value="F002">Faktur 2</option>
                <option value="F003">Faktur 3</option>
            </select>
        </td>
        <td class="col-3">
            <input type="text" class="form-control" disabled value="5" style="background-color: #ffebee; width: 150px !important; height: 40px;">
            <input type="hidden" name="unit_${rowCount + 1}" value="5">
        </td>
        <td class="col-3">
            <input type="text" class="form-control" disabled value="5" style="background-color: #ffebee; width: 150px !important; height: 40px;">
            <input type="hidden" name="harga_khusus_${rowCount + 1}" value="5">
        </td>
        <td class="col-3">
            <input type="text" class="form-control" disabled value="55" style="background-color: #ffebee; width: 150px !important; height: 40px;">
            <input type="hidden" name="total_sales_${rowCount + 1}" value="55">
        </td>
        <td class="col-3">
            <input type="text" class="form-control" disabled value="55" style="background-color: #ffebee; width: 150px !important; height: 40px;">
            <input type="hidden" name="cn_unit_${rowCount + 1}" value="55">
        </td>
        <td class="col-3">
            <input type="text" class="form-control" disabled value="55" style="background-color: #ffebee; width: 150px !important; height: 40px;">
            <input type="hidden" name="total_cn_${rowCount + 1}" value="55">
        </td>
        <td class="col-3">
            <input type="date" class="form-control input-field not-required" name="tanggal_lunas_${rowCount + 1}" value="5" placeholder="Input Tanggal Dikirim">
        </td>
        <td class="col-1" style="text-align: center;">
            <button type="button" class="btn btn-danger btn-sm delete-row-btn">Hapus</button>
        </td>
        </tr>
          `;

            // Tambahkan row baru sebelum row total
            totalRow.insertAdjacentHTML('beforebegin', newRow);

            // Trigger animasi setelah row ditambahkan
            setTimeout(() => {
                const newRowElement = tbody.querySelector('.new-row');
                if (newRowElement) {
                    newRowElement.style.opacity = '1';
                    newRowElement.style.transform = 'translateY(0)';

                    // Hapus class animasi setelah selesai
                    setTimeout(() => {
                        newRowElement.classList.remove('new-row');
                    }, 500);
                }
            }, 10);
        });
        function calculateTotals() {
            let totalSales = 0;
            let totalCnUnit = 0;
            let totalTotalCn = 0;
            document.querySelectorAll('input[name^="total_sales_"]').forEach(input => {
                let val = parseFloat(input.value.replace(/,/g, ''));
                if (!isNaN(val)) totalSales += val;
            });
            document.querySelectorAll('input[name^="cn_unit_"]').forEach(input => {
                let val = parseFloat(input.value.replace(/,/g, ''));
                if (!isNaN(val)) totalCnUnit += val;
            });
            document.querySelectorAll('input[name^="total_cn_"]').forEach(input => {
                let val = parseFloat(input.value.replace(/,/g, ''));
                if (!isNaN(val)) totalTotalCn += val;
            });
            document.getElementById('total-total_sales').textContent = totalSales.toLocaleString('id-ID');
            document.getElementById('total-cn_unit').textContent = totalCnUnit.toLocaleString('id-ID');
            document.getElementById('total-total_cn').textContent = totalTotalCn.toLocaleString('id-ID');
        }
        function updateDeleteRowButtons() {
            const rows = document.querySelectorAll('tbody tr');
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
            calculateTotals();
            updateDeleteRowButtons();
            document.querySelector('tbody').addEventListener('input', function(e) {
                if (e.target && (e.target.name.startsWith('total_sales_') || e.target.name.startsWith('cn_unit_') || e.target.name.startsWith('total_cn_'))) {
                    calculateTotals();
                }
            });
            document.querySelector('tbody').addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('delete-row-btn')) {
                    setTimeout(() => {
                        calculateTotals();
                        updateDeleteRowButtons();
                    }, 50);
                }
            });
            const addRowButton = document.getElementById('addRowButton');
            if (addRowButton) {
                addRowButton.addEventListener('click', function () {
                    setTimeout(() => {
                        calculateTotals();
                        updateDeleteRowButtons();
                    }, 100);
                });
            }
        });
    </script>



@endsection

  


