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

</style>

<button
        type="button"
        class="btn btn-primary btn-floating btn-lg"
        id="btn-back-to-top"
        style="border-radius: 20px;"
        >
  <i class="fas fa-arrow-up"></i>
  <label style="color: #fff!important;"> Back to Top</label>
</button>
<style>
#btn-back-to-top {
    color: #fff;
  position: fixed;
  bottom: 20px;
  padding: 10px !important;
  right: 20px;
  display: none;
  z-index: 1000;
}</style>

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
                        <strong> Validation Error :</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="form1" action="{{ route('store_usulancn') }}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate >
                    @csrf
                                            {{-- breadcrumb form usulan cn --}}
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
                                                    <span class="active">Buat UCN</span>
                                                </div>
                                            </div>
                                            {{-- breadcrumb form usulan cn  --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="flex-grow-1"></div>
                        <div class="title h3 text-center">
                            <h2 style="font-weight: bold; color: #000080;">FORM USULAN CN</h2>
                        </div>
                        <div class="flex-grow-1 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary d-none d-md-block" style="border-radius: 20px;">
                                <i class="fas fa-arrow-alt-circle-right me-2"></i>
                                SUBMIT
                            </button>
                        </div>
                    </div>

                    {{-- form input --}}
                    <div class="card shadow-sm mb-4 border-left-secondary">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center" >
                            <h6 class="m-0 font-weight-extra-bold text-primary">
                               Informasi Pelanggan												
                            </h6>
                            
                        </div>
                        <div class="collapse show" id="header">
                            <div class="card-body">

                                <div class="row g-3">
                                {{-- =========================  BAGIAN KIRI =========================================================== --}}
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="nomor_usulan" value="004/JKT/MAY/2025" placeholder="Input Nomor Usulan" readonly/>
                                            <label>No</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="date" class="form-control" name="tanggal_pengajuan" value="{{ date('Y-m-d') }}" placeholder="" readonly />
                                            <label>Tanggal Pengajuan</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="nama_pelanggan" required>
                                                <option value="" selected disabled>Pilih Nama Pelanggan</option>
                                                <option value="Pelanggan A">Pelanggan A</option>
                                                <option value="Pelanggan B">Pelanggan B</option>
                                                <option value="Pelanggan C">Pelanggan C</option>
                                                <option value="Pelanggan D">Pelanggan D</option>
                                                <option value="Pelanggan E">Pelanggan E</option>
                                            </select>
                                            <label>Nama Pelanggan</label>
                                        </div>
                                    </div>
                                {{-- =========================  BAGIAN KIRI =========================================================== --}}
                                
                                {{-- =========================  BAGIAN KANAN =========================================================== --}}
                                    <div class="col-md-6">
                                        {{-- form A --}}
                                        <div class="form-floating mb-3">
                                            <input type="month" class="form-control input-field not-required clickable-month" name="periode_awal" value="" placeholder="Input Periode Awal" />
                                            <label>Periode Awal</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="month" class="form-control input-field not-required clickable-month" name="periode_akhir" value="" placeholder="Input Periode Akhir" />
                                            <label>Periode Akhir</label>
                                        </div>
                                    </div>
                                {{-- =========================  BAGIAN KANAN =========================================================== --}}
                                </div>
                            </div>
                        </div>
                    </div>
 
                    {{-- ==================================== TABLE =========================================================== --}}
                    <div class="shadow-sm my-4 border-left-secondary p-2" style="border-radius: 10px; background-color: #fff">
                        <h6 class="p-4 m-0 font-weight-extra-bold text-primary">Informasi Produk, Harga, dan CN</h6>
                        <div class="mx-auto bg-white rounded tableinput" style="zoom: 100%;">
                            <div class="table-responsive" style="scrollbar-width: thin; scrollbar-color: #007bff #f8f9fa;">
                                <table class="table table-fixed">
                                    <thead>
                                        <tr style="height: 66px;">
                                            <th scope="col" style="width: 10px; text-align: center; height: 66px !important;">No</th>
                                            <th scope="col" class="col-3" style="width: 80px; text-align: center; height: 66px !important;">LOB</th>
                                            <th scope="col" class="col-3" style="width: 100px; text-align: center; height: 66px !important;">Kode Produk</th>
                                            <th scope="col" class="col-3" style="width: 200px; text-align: center; height: 66px !important;">Nama Produk</th>
                                            <th scope="col" class="col-3" style="width: 150px; text-align: center; height: 66px !important;">HET (Excl)</th>
                                            <th scope="col" class="col-3" style="width: 150px; text-align: center; height: 66px !important;">Harga Khusus (Excl)</th>
                                            <th scope="col" class="col-3" style="width: 150px; text-align: center; height: 66px !important;">HET vs HK (%)</th>
                                            <th scope="col" class="col-3" style="width: 150px; text-align: center; height: 66px !important;">CN / Unit (Rp)</th>
                                            <th scope="col" class="col-3" style="width: 150px; text-align: center; height: 66px !important;">HET vs Harga Akhir (%)</th>
                                            <th scope="col" class="col-3" style="width: 150px; text-align: center; height: 66px !important;">Harga Akhir (HK - CN)</th>
                                            <th scope="col" class="col-3" style="width: 150px; text-align: center; height: 66px !important;">Keterangan(Jika<br> Ada Bonus)</th>
                                            <th scope="col" class="col-1" style="width: 80px; text-align: center; height: 66px !important;">Aksi</th>
                                        </tr>
                                    </thead>

                                    {{-- body --}}
                                    <tbody>
                                        {{-- row 1 --}}
                                        <tr>
                                            <th scope="row" style="width: 10px">1</th>
                                            <td class="col-3">
                                                <select class="form-select" name="lob[]" style="width: 80px !important; height: 40px;"><option value="" selected disabled>Pilih</option><option value="P001">LOB1</option><option value="P002">LOB2</option><option value="P003">LOB3</option></select></td>
                                            <td class="col-3">
                                                <select class="form-select" name="kode_produk[]" style="width: 100px !important; height: 40px;"><option value="" selected disabled>Pilih</option><option value="P001">Produk 1</option><option value="P002">Produk 2</option><option value="P003">Produk 3</option></select></td>
                                            <td class="col-3">
                                                <select class="form-select" name="nama_produk[]" style="width: 200px !important; height: 40px;">
                                                    <option value="" selected disabled>Pilih Nama Produk</option>
                                                    <option value="Produk A">Produk A</option>
                                                    <option value="Produk B">Produk B</option>
                                                    <option value="Produk C">Produk C</option>
                                                </select>
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" name="het[]" value="100000" style="width: 150px !important; height: 40px;">
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" name="harga_khusus[]" value="80000" style="width: 150px !important; height: 40px;">
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                                                <input type="hidden" name="het_vs_hk[]" value="">
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" name="cn[]" value="5000" style="width: 150px !important; height: 40px;">
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                                                <input type="hidden" name="het_vs_harga_akhir[]" value="">
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="10000" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                                                <input type="hidden" name="harga_akhir[]" value="10000">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" name="keterangan[]" placeholder="Masukkan keterangan" style="width: 150px !important; height: 40px;">
                                            </td>
                                            <td class="col-1" style="text-align: center;">
                                                <button type="button" class="btn btn-danger btn-sm delete-row-btn" disabled style="opacity: 0.5; cursor: not-allowed;">Hapus</button>
                                            </td>
                                        </tr>
                                        <tr class="total-row">
                                        </tr>
                                        <tr class="add-input-btn">
                                            <td colspan="11">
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
                    {{-- ===================================  BAGIAN TABLE =========================================================== --}}

                    {{-- ==================================== form CATATAN PENTING =========================================================== --}}
                    <div class="card shadow-sm mb-4 border-left-secondary">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Informasi Penerima CN</h6>
                            {{-- <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#formcatatanpenting1">
                                <i class="fas fa-chevron-down"></i>
                            </button> --}}
                        </div>
                        <div class="collapse show" id="formcatatanpenting1">
                            <div class="card-body">
                                <div class="row g-3">
                                    
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_nama" id="penerima_nama" value="" placeholder="Input Nama" />
                                            <label>Nama</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_jabatan" id="penerima_jabatan" placeholder="Input Jabatan" />
                                            <label>Jabatan</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" name="penerima_nohp" id="penerima_nohp" placeholder="Input No. HP/Telp" />
                                            <label>No. HP/Telp</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 

                    {{-- ==================================== Alasan / Keterangan CN =========================================================== --}}
                    <div class="card shadow-sm mb-4 border-left-secondary">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Alasan / Keterangan CN</h6>
                                {{-- <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#formcatatanpenting2">
                                    <i class="fas fa-chevron-down"></i>
                                </button> --}}
                        </div>
                        <div class="collapse show" id="formcatatanpenting2">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" name="alasan_pemberian_cn" id="alasan_pemberian_cn" placeholder="Input Alasan Pembatalan" style="min-height: 100px;"></textarea>
                                            <label for="alasan_pemberian_cn">Alasan Pemberian CN</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-center d-md-none" style="width: 100%; margin-bottom: 200px;">
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px; width: 95%; height: 50px; font-size: 18px;">
                            <i class="fas fa-arrow-alt-circle-right me-2"></i>
                            SUBMIT
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Auto-hide alert messages / アラートメッセージの自動非表示 --}}
    <script>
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
    </script>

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

    <script>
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
                <select class="form-select" name="lob[]" style="width: 80px !important; height: 40px;">
                    <option value="" selected disabled>Pilih</option>
                    <option value="P001">LOB1</option>
                    <option value="P002">LOB2</option>
                    <option value="P003">LOB3</option>
                </select>
            </td>
            <td class="col-3">
                <select class="form-select" name="kode_produk[]" style="width: 100px !important; height: 40px;">
                    <option value="" selected disabled>Pilih</option>
                    <option value="P001">Produk 1</option>
                    <option value="P002">Produk 2</option>
                    <option value="P003">Produk 3</option>
                </select>
            </td>
            <td class="col-3">
                <select class="form-select" name="nama_produk[]" style="width: 200px !important; height: 40px;">
                    <option value="" selected disabled>Pilih Nama Produk</option>
                    <option value="Produk A">Produk A</option>
                    <option value="Produk B">Produk B</option>
                    <option value="Produk C">Produk C</option>
                </select>
            </td>
            <td class="col-3">
                <input type="text" class="form-control" name="het[]" value="0" style="width: 150px !important; height: 40px;">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" name="harga_khusus[]" value="0" style="width: 150px !important; height: 40px;">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" disabled value="" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                <input type="hidden" name="het_vs_hk[]" value="">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" name="cn[]" value="0" style="width: 150px !important; height: 40px;">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" disabled value="0" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                <input type="hidden" name="het_vs_harga_akhir[]" value="0">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" disabled value="0" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                <input type="hidden" name="harga_akhir[]" value="0">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" name="keterangan[]" placeholder="Masukkan keterangan" style="width: 150px !important; height: 40px;">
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
    </script>



{{-- update row number --}}
    <script>
        // ===========================================update row number===========================================
            function updateRowNumbers() {
                // Ambil semua row input (exclude total-row dan add-input-btn)
                const rows = document.querySelectorAll('tbody tr');
                let number = 1;
                rows.forEach(row => {
                    // Cek jika row ini adalah row input (ada tombol hapus atau bukan total/add button row)
                    if (!row.classList.contains('total-row') && !row.classList.contains('add-input-btn')) {
                        const noCell = row.querySelector('th[scope="row"]');
                        if (noCell) {
                            noCell.textContent = number;
                            number++;
                        }
                    }
                });
            }
            
            // Function untuk mengatur status tombol delete
            function updateDeleteButtons() {
                const inputRows = document.querySelectorAll('tbody tr:not(.total-row):not(.add-input-btn)');
                const deleteButtons = document.querySelectorAll('.delete-row-btn');
                
                // Jika hanya ada 1 row input, disable semua tombol delete
                if (inputRows.length === 1) {
                    deleteButtons.forEach(button => {
                        button.disabled = true;
                        button.style.opacity = '0.5';
                        button.style.cursor = 'not-allowed';
                    });
                } else {
                    // Jika ada lebih dari 1 row, enable semua tombol delete
                    deleteButtons.forEach(button => {
                        button.disabled = false;
                        button.style.opacity = '1';
                        button.style.cursor = 'pointer';
                    });
                }
            }
            
            // Update row numbers when page loads
            document.addEventListener('DOMContentLoaded', function() {
                updateRowNumbers();
                updateDeleteButtons();
            });
            
            document.addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('delete-row-btn')) {
                    // Hapus baris (tr) tempat tombol ini berada
                    const row = e.target.closest('tr');
                    if(row) row.remove();
                    updateRowNumbers(); // update nomor urut setelah hapus
                    updateDeleteButtons(); // update status tombol delete
                }
            });
            
            // Panggil updateRowNumbers juga setelah menambah row
            const addRowButton = document.getElementById('addRowButton');
            if (addRowButton) {
                addRowButton.addEventListener('click', function () {
                    setTimeout(() => {
                        updateRowNumbers();
                        updateDeleteButtons();
                    }, 20);
                });
            }
        // ===========================================update row number===========================================
    </script>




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

{{-- Auto calculate HET vs HK percentage and Harga Akhir --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function calculatePercentageDifference(het, hargaKhusus) {
            if (het == 0) return 0;
            const difference = het - hargaKhusus;
            const percentage = (difference / het) * 100;
            return Math.round(percentage * 100) / 100;
        }
        function calculateHargaAkhir(hargaKhusus, cn) {
            return (parseFloat(hargaKhusus) || 0) - (parseFloat(cn) || 0);
        }
        function calculateHetVsHargaAkhir(het, hargaAkhir) {
            if (het == 0) return 0;
            const difference = het - hargaAkhir;
            const percentage = (difference / het) * 100;
            return Math.round(percentage * 100) / 100;
        }
        function updateAllRows() {
            // Cari semua baris produk pada tbody
            const tbody = document.querySelector('table.table tbody');
            if (!tbody) return;
            const rows = tbody.querySelectorAll('tr');
            rows.forEach(function(row) {
                // Ambil input di dalam baris ini
                const hetInput = row.querySelector('input[name="het[]"]');
                const hargaKhususInput = row.querySelector('input[name="harga_khusus[]"]');
                const cnInput = row.querySelector('input[name="cn[]"]');
                const hetVsHkHidden = row.querySelector('input[name="het_vs_hk[]"]');
                const hetVsHkDisplay = hetVsHkHidden ? hetVsHkHidden.previousElementSibling : null;
                const hargaAkhirHidden = row.querySelector('input[name="harga_akhir[]"]');
                const hargaAkhirDisplay = hargaAkhirHidden ? hargaAkhirHidden.previousElementSibling : null;
                const hetVsHargaAkhirHidden = row.querySelector('input[name="het_vs_harga_akhir[]"]');
                const hetVsHargaAkhirDisplay = hetVsHargaAkhirHidden ? hetVsHargaAkhirHidden.previousElementSibling : null;
                // Hanya proses jika input ada (baris produk)
                if (hetInput && hargaKhususInput && cnInput && hetVsHkHidden && hargaAkhirHidden && hetVsHargaAkhirHidden) {
                    // HET vs HK
                    const hetValue = parseFloat(hetInput.value) || 0;
                    const hargaKhususValue = parseFloat(hargaKhususInput.value) || 0;
                    const percentage = calculatePercentageDifference(hetValue, hargaKhususValue);
                    if (hetVsHkDisplay) hetVsHkDisplay.value = percentage + '%';
                    hetVsHkHidden.value = percentage;
                    // Harga Akhir
                    const cnValue = parseFloat(cnInput.value) || 0;
                    const hargaAkhir = calculateHargaAkhir(hargaKhususValue, cnValue);
                    if (hargaAkhirDisplay) hargaAkhirDisplay.value = hargaAkhir;
                    hargaAkhirHidden.value = hargaAkhir;
                    // HET vs Harga Akhir
                    const percentage2 = calculateHetVsHargaAkhir(hetValue, hargaAkhir);
                    if (hetVsHargaAkhirDisplay) hetVsHargaAkhirDisplay.value = percentage2 + '%';
                    hetVsHargaAkhirHidden.value = percentage2;
                }
            });
        }
        updateAllRows();
        setTimeout(updateAllRows, 100);
        document.addEventListener('input', function(e) {
            if (
                e.target.name === 'het[]' ||
                e.target.name === 'harga_khusus[]' ||
                e.target.name === 'cn[]'
            ) {
                updateAllRows();
            }
        });
        document.addEventListener('blur', function(e) {
            if (
                e.target.name === 'het[]' ||
                e.target.name === 'harga_khusus[]' ||
                e.target.name === 'cn[]'
            ) {
                updateAllRows();
            }
        }, true);
        const addRowButton = document.getElementById('addRowButton');
        if (addRowButton) {
            addRowButton.addEventListener('click', function() {
                setTimeout(updateAllRows, 100);
            });
        }
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('delete-row-btn')) {
                setTimeout(updateAllRows, 100);
            }
        });
    });
</script>





@endsection