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
                        <strong>バリデーションエラー/ばりでーしょんえらー (Validation Error):</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="form1" action="{{ route('store_upcn') }}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate >
                    @csrf
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="flex-grow-1"></div>
                        <div class="title h3 text-center">
                            <h2 style="font-weight: bold; color: #000080;">FORM USULAN CN</h2>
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
                               Informasi Pelanggan												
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
                                            <input type="text" class="form-control" name="nomor_usulan" id="nomor_usulan" value="004/JKT/MAY/2025" placeholder="Input Nomor Usulan" readonly/>
                                            <label>No</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="date" class="form-control" name="tanggal_pengajuan" id="tanggal_pengajuan" value="{{ date('Y-m-d') }}" placeholder="" disabled />
                                            <label>Tanggal Pengajuan</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="nama_pelanggan" id="nama_pelanggan" required>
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
                                {{-- ===========================================================  BAGIAN KIRI =========================================================== --}}
                                
                                {{-- ===========================================================  BAGIAN KANAN =========================================================== --}}
                                    <div class="col-md-6">
                                        {{-- form A --}}
                                        <div class="form-floating mb-3">
                                            <input type="month" class="form-control input-field not-required clickable-month" name="periode_awal" id="periode_awal" value="" placeholder="Input Periode Awal" />
                                            <label>Periode Awal</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="month" class="form-control input-field not-required clickable-month" name="periode_akhir" id="periode_akhir" value="" placeholder="Input Periode Akhir" />
                                            <label>Periode Akhir</label>
                                        </div>
                                    </div>
                                {{-- ===========================================================  BAGIAN KANAN =========================================================== --}}
                                </div>
                            </div>
                        </div>
                    </div>
                                        {{-- form CATATAN PENTING --}}
                                        <div class="card shadow-sm mb-4 border-left-secondary">
                                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                                <h6 class="m-0 font-weight-bold text-primary">INFORMASI PENERIMA CN</h6>
                                                <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#formcatatanpenting1">
                                                    <i class="fas fa-chevron-down"></i>
                                                </button>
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
                    
                                        {{-- Alasan / Keterangan CN --}}
                                        <div class="card shadow-sm mb-4 border-left-secondary">
                                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                                <h6 class="m-0 font-weight-bold text-primary">Alasan / Keterangan CN</h6>
                                                <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#formcatatanpenting2">
                                                    <i class="fas fa-chevron-down"></i>
                                                </button>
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

 
 
                    {{-- ==================================== TABLE =========================================================== --}}
                    <div class="shadow-sm my-4 border-left-secondary p-2" style="border-radius: 10px; background-color: #fff">
                        <h6 class="p-4 m-0 font-weight-extra-bold text-primary">Informasi Produk, Harga, dan CN</h6>
                        <div class="mx-auto bg-white rounded">
                            <div class="table-responsive" style="scrollbar-width: thin; scrollbar-color: #007bff #f8f9fa;">
                                <table class="table table-fixed">
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 10px; text-align: center;">No</th>
                                            <th scope="col" class="col-3" style="text-align: center">LOB</th>
                                            <th scope="col" class="col-3" style="text-align: center">Kode Produk</th>
                                            <th scope="col" class="col-3" style="text-align: center">Nama Produk</th>
                                            <th scope="col" class="col-3" style="text-align: center">HET (Excl)</th>
                                            <th scope="col" class="col-3" style="text-align: center">Harga Khusus (Excl)</th>
                                            <th scope="col" class="col-3" style="text-align: center">HET vs HK (%)</th>
                                            <th scope="col" class="col-3" style="text-align: center">CN / Unit (Rp)</th>
                                            <th scope="col" class="col-3" style="text-align: center">HET vs Harga Akhir (%)</th> 
                                            <th scope="col" class="col-3" style="text-align: center">Harga Akhir (HK - CN)</th>
                                            <th scope="col" class="col-3" style="text-align: center">Keterangan(Jika<br> Ada Bonus)</th>
                                            <th scope="col" class="col-1" style="text-align: center">Aksi</th>
                                        </tr>
                                    </thead>

                                    {{-- body --}}
                                    <tbody>
                                        {{-- row 1 --}}
                                        <tr>
                                            <th scope="row" style="width: 10px">1</th>
                                            <td class="col-3">
                                                <select class="form-select" name="lob_1" id="lob_1" style="width: 80px !important; height: 40px;"><option value="" selected disabled>Pilih</option><option value="P001">LOB1</option><option value="P002">LOB2</option><option value="P003">LOB3</option></select></td>
                                            <td class="col-3">
                                                <select class="form-select" name="kode_produk_1" id="kode_produk_1" style="width: 100px !important; height: 40px;"><option value="" selected disabled>Pilih</option><option value="P001">Produk 1</option><option value="P002">Produk 2</option><option value="P003">Produk 3</option></select></td>
                                            <td class="col-3">
                                                <select class="form-select" name="nama_produk_1" id="nama_produk_1" style="width: 200px !important; height: 40px;">
                                                    <option value="" selected disabled>Pilih Nama Produk</option>
                                                    <option value="Produk A">Produk A</option>
                                                    <option value="Produk B">Produk B</option>
                                                    <option value="Produk C">Produk C</option>
                                                </select>
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" name="het_1" id="het_1" value="100000" style="width: 150px !important; height: 40px;">
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" name="harga_khusus_1" id="harga_khusus_1" value="80000" style="width: 150px !important; height: 40px;">
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                                                <input type="hidden" name="het_vs_hk_1" id="het_vs_hk_1" value="">
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" name="cn_1" id="cn_1" value="5000" style="width: 150px !important; height: 40px;">
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                                                <input type="hidden" name="het_vs_harga_akhir_1" id="het_vs_harga_akhir_1" value="">
                                            </td>
                                            <td class="col-3">
                                                <input type="text" class="form-control" disabled value="10000" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                                                <input type="hidden" name="harga_akhir_1" id="harga_akhir_1" value="10000">
                                            </td>
                                            <td class="" style="display: flex; flex-direction: row; align-items: center; justify-content: center;">
                                                <input type="text" class="form-control" name="keterangan_1" placeholder="Masukkan keterangan" style="width: 150px !important; height: 40px;">
                                            </td>

                                            <td class="col-1" style="text-align: center;">
                                                <button type="button" class="btn btn-danger btn-sm delete-row-btn">Hapus</button>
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
                    {{-- ===========================================================  BAGIAN TABLE =========================================================== --}}

                    {{-- form CATATAN PENTING --}}
                    {{-- <div class="card shadow-sm mb-4 border-left-secondary">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">INFORMASI PENERIMA CN</h6>
                            <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#formcatatanpenting1">
                                <i class="fas fa-chevron-down"></i>
                            </button>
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
                    </div>  --}}

                    {{-- Alasan / Keterangan CN --}}
                    {{-- <div class="card shadow-sm mb-4 border-left-secondary">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Alasan / Keterangan CN</h6>
                            <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#formcatatanpenting2">
                                <i class="fas fa-chevron-down"></i>
                            </button>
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
                    </div>  --}}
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
                <select class="form-select" name="lob_${rowCount + 1}" style="width: 80px !important; height: 40px;">
                    <option value="" selected disabled>Pilih</option>
                    <option value="P001">LOB1</option>
                    <option value="P002">LOB2</option>
                    <option value="P003">LOB3</option>
                </select>
            </td>
            <td class="col-3">
                <select class="form-select" name="kode_produk_${rowCount + 1}" style="width: 100px !important; height: 40px;">
                    <option value="" selected disabled>Pilih</option>
                    <option value="P001">Produk 1</option>
                    <option value="P002">Produk 2</option>
                    <option value="P003">Produk 3</option>
                </select>
            </td>
            <td class="col-3">
                <select class="form-select" name="nama_produk_${rowCount + 1}" style="width: 200px !important; height: 40px;">
                    <option value="" selected disabled>Pilih Nama Produk</option>
                    <option value="Produk A">Produk A</option>
                    <option value="Produk B">Produk B</option>
                    <option value="Produk C">Produk C</option>
                </select>
            </td>
            <td class="col-3">
                <input type="text" class="form-control" name="het_${rowCount + 1}" value="0" style="width: 150px !important; height: 40px;">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" name="harga_khusus_${rowCount + 1}" value="0" style="width: 150px !important; height: 40px;">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" disabled value="" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                <input type="hidden" name="het_vs_hk_${rowCount + 1}" value="">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" name="cn_${rowCount + 1}" value="0" style="width: 150px !important; height: 40px;">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" disabled value="0" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                <input type="hidden" name="het_vs_harga_akhir_${rowCount + 1}" value="0">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" disabled value="0" style="background-color: #ffebee; width: 150px !important; height: 40px;">
                <input type="hidden" name="harga_akhir_${rowCount + 1}" value="0">
            </td>
            <td class="col-3">
                <input type="text" class="form-control" name="keterangan_${rowCount + 1}" placeholder="Masukkan keterangan" style="width: 150px !important; height: 40px;">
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
            
            // Update row numbers when page loads
            document.addEventListener('DOMContentLoaded', function() {
                updateRowNumbers();
            });
            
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
        // Function to calculate percentage difference
        function calculatePercentageDifference(het, hargaKhusus) {
            if (het == 0) return 0;
            const difference = het - hargaKhusus;
            const percentage = (difference / het) * 100;
            return Math.round(percentage * 100) / 100; // Round to 2 decimal places
        }

        // Function to calculate Harga Akhir
        function calculateHargaAkhir(hargaKhusus, cn) {
            return (parseFloat(hargaKhusus) || 0) - (parseFloat(cn) || 0);
        }

        // Function to update HET vs HK for a specific row
        // Display: shows percentage with % symbol (e.g., "20.5%")
        // Database: stores decimal value without % symbol (e.g., 20.5)
        function updateHetVsHk(rowIndex) {
            const hetInput = document.querySelector(`input[name="het_${rowIndex}"]`);
            const hargaKhususInput = document.querySelector(`input[name="harga_khusus_${rowIndex}"]`);
            const hetVsHkHidden = document.querySelector(`input[name="het_vs_hk_${rowIndex}"]`);
            
            if (hetInput && hargaKhususInput && hetVsHkHidden) {
                const hetVsHkDisplay = hetVsHkHidden.previousElementSibling;
                
                const hetValue = parseFloat(hetInput.value) || 0;
                const hargaKhususValue = parseFloat(hargaKhususInput.value) || 0;
                const percentage = calculatePercentageDifference(hetValue, hargaKhususValue);
                
                // Update display with % suffix (for visual only)
                if (hetVsHkDisplay) {
                    hetVsHkDisplay.value = percentage + '%';
                }
                // Update hidden input with decimal value (without % for database)
                hetVsHkHidden.value = percentage;
            }
        }

        // Function to update Harga Akhir for a specific row
        function updateHargaAkhir(rowIndex) {
            const hargaKhususInput = document.querySelector(`input[name="harga_khusus_${rowIndex}"]`);
            const cnInput = document.querySelector(`input[name="cn_${rowIndex}"]`);
            const hargaAkhirHidden = document.querySelector(`input[name="harga_akhir_${rowIndex}"]`);
            if (hargaKhususInput && cnInput && hargaAkhirHidden) {
                const hargaAkhirDisplay = hargaAkhirHidden.previousElementSibling;
                const hargaAkhir = calculateHargaAkhir(hargaKhususInput.value, cnInput.value);
                if (hargaAkhirDisplay) {
                    hargaAkhirDisplay.value = hargaAkhir;
                }
                hargaAkhirHidden.value = hargaAkhir;
            }
        }

        // Function to calculate HET vs Harga Akhir percentage
        function calculateHetVsHargaAkhir(het, hargaAkhir) {
            if (het == 0) return 0;
            const difference = het - hargaAkhir;
            const percentage = (difference / het) * 100;
            return Math.round(percentage * 100) / 100; // Round to 2 decimal places
        }

        // Function to update HET vs Harga Akhir for a specific row
        function updateHetVsHargaAkhir(rowIndex) {
            const hetInput = document.querySelector(`input[name="het_${rowIndex}"]`);
            const hargaAkhirHidden = document.querySelector(`input[name="harga_akhir_${rowIndex}"]`);
            const hetVsHargaAkhirHidden = document.querySelector(`input[name="het_vs_harga_akhir_${rowIndex}"]`);
            if (hetInput && hargaAkhirHidden && hetVsHargaAkhirHidden) {
                const hetVsHargaAkhirDisplay = hetVsHargaAkhirHidden.previousElementSibling;
                const hetValue = parseFloat(hetInput.value) || 0;
                const hargaAkhirValue = parseFloat(hargaAkhirHidden.value) || 0;
                const percentage = calculateHetVsHargaAkhir(hetValue, hargaAkhirValue);
                if (hetVsHargaAkhirDisplay) {
                    hetVsHargaAkhirDisplay.value = percentage + '%';
                }
                hetVsHargaAkhirHidden.value = percentage;
            }
        }

        // Function to update all rows
        function updateAllRows() {
            // Get all hidden inputs for het_vs_hk to determine row count
            const hetVsHkInputs = document.querySelectorAll('input[name^="het_vs_hk_"]');
            hetVsHkInputs.forEach((input) => {
                const rowIndex = input.name.split('_').pop();
                updateHetVsHk(rowIndex);
                updateHargaAkhir(rowIndex);
                updateHetVsHargaAkhir(rowIndex);
            });
        }

        // Initial calculation
        updateAllRows();
        setTimeout(() => {
            updateHetVsHk(1);
            updateHargaAkhir(1);
            updateHetVsHargaAkhir(1);
        }, 100);

        // Listen for changes in HET, Harga Khusus, CN, or Harga Akhir inputs using event delegation
        document.addEventListener('input', function(e) {
            if (e.target.name) {
                if (e.target.name.startsWith('het_') || e.target.name.startsWith('harga_khusus_')) {
                    const rowIndex = e.target.name.split('_').pop();
                    updateHetVsHk(rowIndex);
                    updateHargaAkhir(rowIndex);
                    updateHetVsHargaAkhir(rowIndex);
                }
                if (e.target.name.startsWith('cn_')) {
                    const rowIndex = e.target.name.split('_').pop();
                    updateHargaAkhir(rowIndex);
                    updateHetVsHargaAkhir(rowIndex);
                }
            }
        });

        // Also listen for blur events to ensure calculation happens when user finishes typing
        document.addEventListener('blur', function(e) {
            if (e.target.name) {
                if (e.target.name.startsWith('het_') || e.target.name.startsWith('harga_khusus_')) {
                    const rowIndex = e.target.name.split('_').pop();
                    updateHetVsHk(rowIndex);
                    updateHargaAkhir(rowIndex);
                    updateHetVsHargaAkhir(rowIndex);
                }
                if (e.target.name.startsWith('cn_')) {
                    const rowIndex = e.target.name.split('_').pop();
                    updateHargaAkhir(rowIndex);
                    updateHetVsHargaAkhir(rowIndex);
                }
            }
        }, true);

        // Update calculation when new rows are added
        const addRowButton = document.getElementById('addRowButton');
        if (addRowButton) {
            addRowButton.addEventListener('click', function() {
                setTimeout(() => {
                    updateAllRows();
                }, 100);
            });
        }

        // Also update when rows are deleted
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('delete-row-btn')) {
                setTimeout(() => {
                    updateAllRows();
                }, 100);
            }
        });
    });
</script>


  


@endsection