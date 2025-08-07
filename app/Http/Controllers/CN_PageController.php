<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Bookdraft;
use App\Models\Customer;
use App\Models\OrderDetail;
use App\Models\FormUPCN;
use App\Models\UpcnSales;
use App\Models\UPCNApproval;
use App\Models\InformasiProdukHargadanCN;
use Illuminate\Support\Facades\Log;

class CN_PageController extends Controller 
{

// ========================= Halaman Form Pencairan CN ==============================
    public function form() {
        $currentUser = auth()->user();
        if (!$currentUser) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        $hasAERole = \DB::table('upcn_role_user')
            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
            ->where('upcn_role_user.user_id', $currentUser->id)
            ->where('upcn_roles.role', 'AE')
            ->exists();
        if (!$hasAERole) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Anda tidak memiliki akses. Silakan login dengan akun AE.');
        }
        // alur logika:
        // 1. Menampilkan halaman form usulan pencairan CN (UPCN) kosong untuk diisi user.
        // 2. Tidak ada data yang diproses, hanya return view.
        // kode logika di bawah ini
        return view('cn.form_pencairancn');
    }
    public function store_upcn(Request $request)
    {
        // alur logika:
        // 1. Validasi seluruh input form utama dan penerima (header & penerima) agar data wajib terisi.
        // 2. Simpan data FormUPCN (header) ke database dan ambil id-nya.
        // 3. Loop seluruh baris sales yang dikirim dari form (dengan penamaan berurutan: tanggal_1, tanggal_2, dst), lalu simpan ke tabel UpcnSales.
        // 4. Simpan data approval untuk setiap role ke tabel UPCNApproval.
        // 5. Redirect kembali ke halaman form dengan pesan sukses jika proses simpan berhasil.
        // kode logika di bawah ini
        $request->validate([
            'sektor' => 'required',
            'nomeroutlet' => 'required',
            'namaoutlet' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
            'telp' => 'required',
            'cabang' => 'required',
            'namaas' => 'required',
            'namaae' => 'required',
            'rencanatransfer' => 'required',
            // PENERIMA validation
            'penerima_nama' => 'required',
            'penerima_bank' => 'required',
            'penerima_norek' => 'required',
            'penerima_jabatan' => 'required',
            'penerima_nohp' => 'required',
            'penerima_nominal_cn' => 'required',
        ]);

        // Debug: Log data yang akan disimpan
        \Log::info('Data yang akan disimpan:', [
            'tanggal_dibuat' => $request->input('tanggal_dibuat', now()),
            'sektor' => $request->sektor,
            'nomeroutlet' => $request->nomeroutlet,
            'namaoutlet' => $request->namaoutlet,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'telp' => $request->telp,
            'cabang' => $request->cabang,
            'namaas' => $request->namaas,
            'namaae' => $request->namaae,
            'rencanatransfer' => $request->rencanatransfer,
            // PENERIMA data
            'penerima_nama' => $request->penerima_nama,
            'penerima_bank' => $request->penerima_bank,
            'penerima_norek' => $request->penerima_norek,
            'penerima_jabatan' => $request->penerima_jabatan,
            'penerima_nohp' => $request->penerima_nohp,
            'penerima_nominal_cn' => $request->penerima_nominal_cn,
        ]);

        // 保存/hozon (simpan) data ke form_upcns dan simpan ID ke variabel
        $formUpcn = FormUPCN::create([
            'tanggal_dibuat' => $request->input('tanggal_dibuat', now()),
            'sektor' => $request->sektor,
            'nomeroutlet' => $request->nomeroutlet,
            'namaoutlet' => $request->namaoutlet,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'telp' => $request->telp,
            'cabang' => $request->cabang,
            'namaas' => $request->namaas,
            'namaae' => $request->namaae,
            'rencanatransfer' => $request->rencanatransfer,
            // PENERIMA fields
            'penerima_nama' => $request->penerima_nama,
            'penerima_bank' => $request->penerima_bank,
            'penerima_norek' => $request->penerima_norek,
            'penerima_jabatan' => $request->penerima_jabatan,
            'penerima_nohp' => $request->penerima_nohp,
            'penerima_nominal_cn' => $request->penerima_nominal_cn,
        ]);

        // ID yang otomatis terbentuk disimpan dalam variabel $formUpcnId
        $formUpcnId = $formUpcn->id;

        // Ambil semua data row dari form (フォーム/foomu)
        $rows = [];
        $i = 1;
        while ($request->has('tanggal_' . $i)) {
            $rows[] = [
                'upcn_id' => $formUpcnId,
                'tanggal' => $request->input('tanggal_' . $i),
                'kode_produk' => $request->input('kode_produk_' . $i),
                'nama_produk' => $request->input('nama_produk_' . $i),
                'no_faktur' => $request->input('no_faktur_' . $i),
                'unit' => $request->input('unit_' . $i),
                'harga_khusus' => $request->input('harga_khusus_' . $i),
                'total_sales' => $request->input('total_sales_' . $i),
                'cn_per_unit' => $request->input('cn_unit_' . $i),
                'total_cn' => $request->input('total_cn_' . $i),
                'tanggal_lunas' => $request->input('tanggal_lunas_' . $i),
                'status_approval' => 'yes', // ハードコード/haadokoodo
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $i++;
        }

        if (!empty($rows)) {
            UpcnSales::insert($rows);
        }

        // ==========================(Simpan data APPROVAL untuk UPCN)===============================
        $upcnRoles = ['AE', 'AS', 'RAM', 'MS', 'SSO','AR','PE', 'SM', 'CGM', 'FAM'];
        foreach ($upcnRoles as $role) {
            // Ambil role ID dari table upcn_roles
            $roleId = DB::table('upcn_roles')->where('role', $role)->value('id');
            if ($roleId) {
                // Ambil user ID dari table upcn_role_user
                $userId = DB::table('upcn_role_user')->where('upcn_role_id', $roleId)->value('user_id');
                if ($userId) {
                    $status = 'Pending';
                    if ($role === 'AE') {
                        $status = 'Submitted';
                    }
                    \App\Models\UPCNApproval::create([
                        'upcn_id' => $formUpcnId,
                        'user_id' => $userId,
                        'role' => $role,
                        'status' => $status,
                        'note' => null,
                        'action_date' => now(),
                    ]);
                }
            }
        }
        // ==========================(END Simpan data APPROVAL untuk UPCN)===============================

        return redirect()->back()->with('success', ' (Data berhasil disimpan)');
    }
// ========================= END form Pencairan CN ==================================
// ====
// ====
// ====
// ====
// ====
// ====
// ====
// ========================= Monitoring CN      ==================================
    public function monitor_upcn()
    {
        // alur logika:
        // 1. Mengambil seluruh data FormUPCN dari database.
        // 2. Menampilkan data ke halaman monitoring UPCN.
        // kode logika di bawah ini
        $upcns = \App\Models\FormUPCN::all();
        return view('cn.monitor_upcn', compact('upcns'));
    }

    public function monitor_ucn()
    {
        // alur logika:
        // 1. Mengambil seluruh data FormUCN dari database.
        // 2. Menampilkan data ke halaman monitoring UCN.
        // kode logika di bawah ini
        $ucns = \App\Models\FormUCN::all();
        return view('cn.monitor_ucn', compact('ucns'));
    }
// ========================= END Monitoring CN  ==================================
// ====
// ====
// ====
// ====
// ====
// ====
// ====
// ========================= HALAMAN FORM usulan CN ======================================
    public function form_usulancn() {
        // Cek apakah user memiliki role AE
        $currentUser = auth()->user();
        if (!$currentUser) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        $hasAERole = \DB::table('upcn_role_user')
            ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
            ->where('upcn_role_user.user_id', $currentUser->id)
            ->where('upcn_roles.role', 'AE')
            ->exists();
        if (!$hasAERole) {
            // return redirect()->back()->with('error', 'Anda tidak memiliki akses. Hanya user dengan role AE yang dapat mengakses halaman ini.');
            // return redirect()->route('monitor_ucn')->with('error', 'Anda tidak memiliki akses. Hanya user dengan role AE yang dapat mengakses halaman ini.');
            auth()->logout();
            return redirect()->route('login')->with('error', 'Anda tidak memiliki akses. Silakan login dengan akun AE.');
        }
        // alur logika:
        // 1. Menampilkan halaman form usulan CN kosong untuk diisi user.
        // 2. Tidak ada data yang diproses, hanya return view.
        // kode logika di bawah ini
        return view('cn.form_usulancn');
    }

    public function store_usulancn(Request $request){
    // ============(Simpan data Header UCN)===============================
        // alur logika:
        // 1. Validasi seluruh input form usulan CN.
        // 2. Simpan data FormUCN (header) ke database dan ambil id-nya.
        // 3. Simpan detail produk ke tabel InformasiProdukHargadanCN jika ada.
        // 4. Simpan data approval untuk setiap role ke tabel UCNApproval.
        // 5. Redirect kembali ke halaman form dengan pesan sukses jika proses simpan berhasil.
        // kode logika di bawah ini
        $request->validate([
            'nomor_usulan' => 'required',
            'tanggal_pengajuan' => 'required|date',
            'nama_pelanggan' => 'required',
            'periode_awal' => 'required',
            'periode_akhir' => 'required',
            'penerima_nama' => 'required',
            'penerima_jabatan' => 'required',
            'penerima_nohp' => 'required',
            'alasan_pemberian_cn' => 'nullable',
        ]);
        $formUcn = \App\Models\FormUCN::create([
            'no' => $request->nomor_usulan,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'nama_pelanggan' => $request->nama_pelanggan,
            'periode_awal' => $request->periode_awal,
            'periode_akhir' => $request->periode_akhir,
            'penerima_nama' => $request->penerima_nama,
            'penerima_jabatan' => $request->penerima_jabatan,
            'penerima_nohp' => $request->penerima_nohp,
            'alasan_pemberian_cn' => $request->alasan_pemberian_cn,
        ]);
        $formUcnId = $formUcn->id;
    // ============(END Simpan data Header UCN)===============================
    
    // ============(Simpan data produk)===============================
        // alur logika:
        // 1. Jika ada data lob, count jumlah data.
        // 2. Loop sebanyak jumlah data.
        // 3. Untuk setiap data, simpan ke tabel InformasiProdukHargadanCN.
        // 4. Simpan data lob, kode produk, nama produk, het, harga khusus, cn, het vs hk, het vs harga akhir, harga akhir, dan keterangan.
        // kode logika di bawah ini
        if ($request->has('lob')) {
            $count = count($request->lob);
            for ($i = 0; $i < $count; $i++) {
                \App\Models\InformasiProdukHargadanCN::create([
                    'ucn_id' => $formUcnId,
                    'lob' => $request->lob[$i] ?? null,
                    'kode_produk' => $request->kode_produk[$i] ?? null,
                    'nama_produk' => $request->nama_produk[$i] ?? null,
                    'het' => $request->het[$i] ?? null,
                    'harga_khusus' => $request->harga_khusus[$i] ?? null,
                    'cn' => $request->cn[$i] ?? null,
                    'het_vs_hk' => $request->het_vs_hk[$i] ?? null,
                    'het_vs_harga_akhir' => $request->het_vs_harga_akhir[$i] ?? null,
                    'harga_akhir' => $request->harga_akhir[$i] ?? null,
                    'keterangan' => $request->keterangan[$i] ?? null,
                ]);
            }
        }
    // ============ END (Simpan data produk)===============================

    // ============(Simpan data APPROVAL )===============================
        // Mencari dan insert data approval untuk semua role UCN
        $ucnRoles = ['AE', 'AS', 'RAM', 'PE', 'SM', 'CGM'];
        foreach ($ucnRoles as $role) {
            // Ambil role ID dari table upcn_roles
            $roleId = DB::table('upcn_roles')->where('role', $role)->value('id');
            if ($roleId) {
                // Ambil user ID dari table upcn_role_user
                $userId = DB::table('upcn_role_user')->where('upcn_role_id', $roleId)->value('user_id');
                if ($userId) {
                    $status = 'Pending';
                    if ($role === 'AE') {
                        $status = 'Submitted';
                    }
                    
                    \App\Models\UCNApproval::create([
                        'ucn_id' => $formUcnId,
                        'user_id' => $userId,
                        'role' => $role,
                        'status' => $status,
                        'note' => null,
                        'action_date' => now(),
                    ]);
                }
            }
        }
    // ============(END Simpan data APPROVAL)===============================
    return redirect()->back()->with('success', 'Data usulan CN berhasil disimpan.');
    }
// ========================= END FORM usulan CN ==========================================
// ====
// ====
// ====
// ====
// ====
// ====
// ====
// ======================== (Halaman Detail USULAN CN) ====================================
    public function detail_ucn($id){
        // alur logika:
        // 1. Mengambil data FormUCN berdasarkan id.
        // 2. Mengambil data detail produk dari tabel InformasiProdukHargadanCN.
        // 3. Mengambil data approval untuk UCN dari tabel UCNApproval.
        // 4. Mengambil nama user per role untuk ditampilkan.
        // 5. Menampilkan data ke halaman detail UCN.
        // kode logika di bawah ini
        $ucn = \App\Models\FormUCN::find($id);
        $ucn_informasi_produk_hargadan_cn = \App\Models\InformasiProdukHargadanCN::where('ucn_id', $id)->get();
        
        // Ambil data approval berdasarkan role
        $ucn_approvals = \App\Models\UCNApproval::where('ucn_id', $id)->get();
        
        // ユーザー名を取得 (Ambil nama user berdasarkan role)
        $users_by_role = $this->getUsersByRoleforUCN();
        
        return view('cn.detail_ucn', compact('ucn', 'ucn_approvals', 'ucn_informasi_produk_hargadan_cn', 'users_by_role'));
    }
    private function getUsersByRoleforUCN(){
        // alur logika:
        // 1. Loop seluruh role yang ada.
        // 2. Untuk setiap role, ambil user yang terkait dari tabel upcn_roles dan upcn_role_user.
        // 3. Return array nama user per role (atau 'N/A' jika tidak ada).
        // kode logika di bawah ini
        $roles = ['AE', 'AS', 'RAM', 'PE', 'SM', 'CGM'];
        $users_by_role = [];
        
        foreach ($roles as $role) {
            $upcnRole = \App\Models\UpcnRole::where('role', $role)->first();
            if ($upcnRole) {
                $users = $upcnRole->users()->get();
                $users_by_role[$role] = $users->pluck('nama_lengkap')->first() ?? 'N/A';
            } else {
                $users_by_role[$role] = 'N/A';
            }
        }
        
        return $users_by_role;
    }
    public function detail_track_ucn_approval($id){
                         // Ambil data UCN dan approval
                         $id_ucn = $id;
                         $ucn = \App\Models\FormUCN::find($id);
                         $ucn_approvals = \App\Models\UCNApproval::where('ucn_id', $id)->orderBy('id')->get();

                         // Urutan role approval
                         $roles = ['AE', 'AS', 'RAM', 'PE', 'SM', 'CGM'];
                         $role_labels = [
                              'AE' => 'SUBMITTED',
                              'AS' => 'APPROVED',
                              'RAM' => 'APPROVED',
                              'PE' => 'APPROVED',
                              'SM' => 'APPROVED',
                              'CGM' => 'APPROVED',
                         ];

                         // Ambil data user per role
                         $users_by_role = $this->getUsersByRoleforUCN();

                         // Siapkan data step
                         $steps = [];
                         $last_approved_time = null;
                         $pending_found = false;
                         $next_approval_shown = false;
                         $prev_action_date = null;
                         foreach ($roles as $role) {
                              $approval = $ucn_approvals->where('role', $role)->first();
                              if ($role == 'AE' && $approval && $approval->status == 'Submitted') {
                                   $action_date = $approval->action_date ? \Carbon\Carbon::parse($approval->action_date) : null;
                                   $steps[] = [
                                        'status' => 'approved',
                                        'label' => $role_labels[$role],
                                        'date' => $action_date,
                                        'desc' => "UCN $role_labels[$role] by " . $users_by_role[$role],
                                        'duration_badge' => '', // AE tidak ada badge durasi
                                   ];
                                   $last_approved_time = $action_date;
                                   $prev_action_date = $action_date;
                              } elseif ($approval && $approval->status == 'Approved') {
                                   $action_date = $approval->action_date ? \Carbon\Carbon::parse($approval->action_date) : null;
                                   // Hitung durasi dari prev_action_date ke action_date
                                   $duration_badge = '';
                                   if ($prev_action_date && $action_date) {
                                    $diff = $prev_action_date->diff($action_date);
                                    if ($diff->d >= 1) {
                                        $duration_badge = $diff->d . 'd';
                                    } elseif ($diff->h >= 1) {
                                        $duration_badge = $diff->h . 'h';
                                    } elseif ($diff->i >= 1) {
                                        $duration_badge = $diff->i . 'm';
                                    } else {
                                        $duration_badge = '0m';
                                    }
                                    }                                
                                   $steps[] = [
                                        'status' => 'approved',
                                        'label' => $role_labels[$role],
                                        'date' => $action_date,
                                        'desc' => "UCN $role_labels[$role] by " . $users_by_role[$role],
                                        'duration_badge' => $duration_badge,
                                        'duration_badge_formatted' => $this->getFormattedDurationBadge($prev_action_date, $action_date), // versi baru untuk UCN view
                                   ];
                                   $last_approved_time = $action_date;
                                   $prev_action_date = $action_date;
                              } elseif ($approval && $approval->status == 'Rejected') {
                                   $action_date = $approval->action_date ? \Carbon\Carbon::parse($approval->action_date) : null;
                                   $steps[] = [
                                        'status' => 'rejected',
                                        'label' => "REJECTED",
                                        'date' => $action_date,
                                        'desc' => "UCN REJECTED by " . $users_by_role[$role],
                                        'note' => $approval->note ?? '',
                                   ];
                                   $pending_found = true;
                                   // Setelah rejected, step berikutnya tetap waiting
                              } elseif (!$pending_found) {
                                   $steps[] = [
                                        'status' => 'pending',
                                        'label' => "UCN Menunggu Persetujuan dari " . $users_by_role[$role],
                                        'date' => null,
                                        'desc' => null,
                                        'is_current' => true, // Menandai ini sebagai current pending
                                   ];
                                   $pending_found = true;
                              } elseif (!$next_approval_shown) {
                                   // Tampilkan hanya next approval step yang terdekat
                                   $steps[] = [
                                        'status' => 'next_approval',
                                        'label' => "Next Approval Step: " . $role,
                                        'date' => null,
                                        'desc' => null,
                                   ];
                                   $next_approval_shown = true;
                              }
                              // Role yang lebih jauh dari pending tidak ditampilkan (hidden)
                         }
                         

                         // Hitung summary durasi antar approval
                         $summary = [];
                         $prev_time = $ucn->created_at;
                         foreach ($roles as $role) {
                              $approval = $ucn_approvals->where('role', $role)->first();
                              if (
                                   ($role == 'AE' && $approval && $approval->status == 'Submitted') ||
                                   ($role != 'AE' && $approval && $approval->status == 'Approved')
                              ) {
                                   $action_date = $approval->action_date ? \Carbon\Carbon::parse($approval->action_date) : null;
                                   $duration = ($prev_time && $action_date) ? $action_date->diff($prev_time) : null;
                                   $summary[] = [
                                        'from' => $prev_time,
                                        'to' => $action_date,
                                        'role' => $users_by_role[$role],
                                        'duration' => $duration,
                                   ];
                                   $prev_time = $action_date;
                              } else {
                                   break;
                              }
                         }

                         // Hitung total durasi dari action_date AE sampai action_date CGM
                         $total_duration = null;
                         $ae_action_date = null;
                         $last_approved_date = null;
                         
                         // Cari action_date AE
                         $ae_approval = $ucn_approvals->where('role', 'AE')->first();
                         if ($ae_approval && $ae_approval->status == 'Submitted') {
                              $ae_action_date = $ae_approval->action_date ? \Carbon\Carbon::parse($ae_approval->action_date) : null;
                         }
                         
                         // Cari action_date terakhir yang approved
                         foreach (array_reverse($roles) as $role) {
                              $approval = $ucn_approvals->where('role', $role)->first();
                              if (
                                   ($role == 'AE' && $approval && $approval->status == 'Submitted') ||
                                   ($role != 'AE' && $approval && $approval->status == 'Approved')
                              ) {
                                   $last_approved_date = $approval->action_date ? \Carbon\Carbon::parse($approval->action_date) : null;
                                   break;
                              }
                         }
                         
                         // Hitung total durasi dari AE action_date sampai last_approved_date
                         if ($ae_action_date && $last_approved_date) {
                              $total_duration = $ae_action_date->diff($last_approved_date);
                         }

                         return view('cn.tracking_ucn_approval', compact('id_ucn','ucn', 'steps', 'summary','total_duration', 'ae_action_date', 'last_approved_date'));
                        //   return view('cn.tracking_upcn_approval', compact(
                        //     'id_upcn',
                        //     'upcn',
                        //     'steps',
                        //     'summary',
                        //     'total_duration',
                        //     'ae_action_date',
                        //     'last_approved_date'
                        // ));
    }
    private function getFormattedDurationBadge(\Carbon\Carbon $start, \Carbon\Carbon $end){
        $diff = $start->diff($end);
        $parts = [];
    
        if ($diff->y > 0) {
            $parts[] = $diff->y . 'Y';
        }
        if ($diff->m > 0) {
            $parts[] = $diff->m . 'M';
        }
        if ($diff->d > 0) {
            $parts[] = $diff->d . 'd';
        }
    
        if (empty($parts) && $diff->h > 0) {
            $parts[] = $diff->h . 'h';
        }
        if (empty($parts) && $diff->i > 0) {
            $parts[] = $diff->i . 'm';
        }
        if (empty($parts)) {
            $parts[] = '0m';
        }
    
        return implode(' ', $parts);
    }
    
// ======================== (Halaman Detail USULAN CN) ====================================
// ======================== Halaman Detail UPCN  ==========================================
    public function detail_upcn($id){
        // alur logika:
        // 1. Mengambil data FormUPCN berdasarkan id.
        // 2. Mengambil data detail UpcnSales yang terkait dengan upcn_id.
        // 3. Mengambil data approval untuk UPCN dari tabel UPCNApproval.
        // 4. Mengambil nama user per role untuk ditampilkan.
        // 5. Menampilkan data ke halaman detail UPCN.
        // kode logika di bawah ini
        $upcn = \App\Models\FormUPCN::find($id);
        $upcn_sales = $upcn->upcn_sales; // relasi, otomatis ambil data yang upcn_id = $id
       
        // ambil data approval berdasarkan role untuk UPCN
        $upcn_approvals = \App\Models\UPCNApproval::where('upcn_id', $id)->get();
        
        // ユーザー名を取得 (Ambil nama user berdasarkan role untuk UPCN)
        $users_by_role = $this->getUsersByRoleforUPCN();
        
        return view('cn.detail_upcn', compact('upcn', 'upcn_sales', 'upcn_approvals', 'users_by_role'));
    }
    private function getUsersByRoleforUPCN(){
        // alur logika:
        // 1. Loop seluruh role yang ada.
        // 2. Untuk setiap role, ambil user yang terkait dari tabel upcn_roles dan upcn_role_user.
        // 3. Return array nama user per role (atau 'N/A' jika tidak ada).
        // kode logika di bawah ini
        $roles = ['AE', 'AS', 'RAM', 'MS', 'SSO', 'AR', 'PE', 'SM', 'CGM', 'FAM'];
        $users_by_role = [];
        
        foreach ($roles as $role) {
            $upcnRole = \App\Models\UpcnRole::where('role', $role)->first();
            if ($upcnRole) {
                $users = $upcnRole->users()->get();
                $users_by_role[$role] = $users->pluck('nama_lengkap')->first() ?? 'N/A';
            } else {
                $users_by_role[$role] = 'N/A';
            }
        }
        
        return $users_by_role;
    }
    // buatkan function detail_track_upcn_approval 
    public function detail_track_upcn_approval($id){
    // Ambil data UPCN dan approval
    $id_upcn = $id;
    $upcn = \App\Models\FormUPCN::find($id);
    $upcn_approvals = \App\Models\UPCNApproval::where('upcn_id', $id)->orderBy('id')->get();

    // Urutan role approval
    $roles = ['AE', 'AS', 'RAM', 'MS', 'SSO', 'AR', 'PE', 'SM', 'CGM', 'FAM'];
    $role_labels = [
        'AE' => 'SUBMITTED',
        'AS' => 'APPROVED',
        'RAM' => 'APPROVED',
        'MS' => 'APPROVED',
        'SSO' => 'APPROVED',
        'AR' => 'APPROVED',
        'PE' => 'APPROVED',
        'SM' => 'APPROVED',
        'CGM' => 'APPROVED',
        'FAM' => 'APPROVED',
    ];

    // Ambil data user per role
    $users_by_role = $this->getUsersByRoleforUPCN();

    // Siapkan data step
    $steps = [];
    $pending_found = false;
    $next_approval_shown = false;
    $prev_action_date = null;

    foreach ($roles as $role) {
        $approval = $upcn_approvals->where('role', $role)->first();

        if ($role == 'AE' && $approval && $approval->status == 'Submitted') {
            $action_date = $approval->action_date ? \Carbon\Carbon::parse($approval->action_date) : null;
            $steps[] = [
                'status' => 'approved',
                'label' => $role_labels[$role],
                'date' => $action_date,
                'desc' => "UPCN {$role_labels[$role]} by " . $users_by_role[$role],
                'duration_badge' => '',
            ];
            $prev_action_date = $action_date;
        } elseif ($approval && $approval->status == 'Approved') {
            $action_date = $approval->action_date ? \Carbon\Carbon::parse($approval->action_date) : null;
            $duration_badge = '';
            if ($prev_action_date && $action_date) {
                $diff = $prev_action_date->diff($action_date);
                if ($diff->d >= 1) {
                    $duration_badge = $diff->d . 'd';
                } elseif ($diff->h >= 1) {
                    $duration_badge = $diff->h . 'h';
                } elseif ($diff->i >= 1) {
                    $duration_badge = $diff->i . 'm';
                } else {
                    $duration_badge = '0m';
                }
            }

            $steps[] = [
                'status' => 'approved',
                'label' => $role_labels[$role],
                'date' => $action_date,
                'desc' => "UPCN {$role_labels[$role]} by " . $users_by_role[$role],
                'duration_badge' => $duration_badge,
                'duration_badge_formatted' => $this->getFormattedDurationBadge($prev_action_date, $action_date), // versi baru untuk UCN view
            ];
            $prev_action_date = $action_date;
        } elseif ($approval && $approval->status == 'Rejected') {
            $action_date = $approval->action_date ? \Carbon\Carbon::parse($approval->action_date) : null;
            $steps[] = [
                'status' => 'rejected',
                'label' => "REJECTED",
                'date' => $action_date,
                'desc' => "UPCN REJECTED by " . $users_by_role[$role],
                'note' => $approval->note ?? '',
            ];
            $pending_found = true;
        } elseif (!$pending_found) {
            $steps[] = [
                'status' => 'pending',
                'label' => "UPCN Menunggu Persetujuan dari " . $users_by_role[$role],
                'date' => null,
                'desc' => null,
                'is_current' => true,
            ];
            $pending_found = true;
        } elseif (!$next_approval_shown) {
            $steps[] = [
                'status' => 'next_approval',
                'label' => "Next Approval Step: " . $role,
                'date' => null,
                'desc' => null,
            ];
            $next_approval_shown = true;
        }
    }
    // end step

    // Hitung summary durasi antar approval
    $summary = [];
    $prev_time = $upcn->created_at;
    foreach ($roles as $role) {
        $approval = $upcn_approvals->where('role', $role)->first();
        if (
            ($role == 'AE' && $approval && $approval->status == 'Submitted') ||
            ($role != 'AE' && $approval && $approval->status == 'Approved')
        ) {
            $action_date = $approval->action_date ? \Carbon\Carbon::parse($approval->action_date) : null;
            $duration = ($prev_time && $action_date) ? $action_date->diff($prev_time) : null;
            $summary[] = [
                'from' => $prev_time,
                'to' => $action_date,
                'role' => $users_by_role[$role],
                'duration' => $duration,
            ];
            $prev_time = $action_date;
        } else {
            break;
        }
    }

    // Hitung total durasi
    $total_duration = null;
    $ae_action_date = null;
    $last_approved_date = null;

    $ae_approval = $upcn_approvals->where('role', 'AE')->first();
    if ($ae_approval && $ae_approval->status == 'Submitted') {
        $ae_action_date = $ae_approval->action_date ? \Carbon\Carbon::parse($ae_approval->action_date) : null;
    }

    foreach (array_reverse($roles) as $role) {
        $approval = $upcn_approvals->where('role', $role)->first();
        if (
            ($role == 'AE' && $approval && $approval->status == 'Submitted') ||
            ($role != 'AE' && $approval && $approval->status == 'Approved')
        ) {
            $last_approved_date = $approval->action_date ? \Carbon\Carbon::parse($approval->action_date) : null;
            break;
        }
    }

    if ($ae_action_date && $last_approved_date) {
        $total_duration = $ae_action_date->diff($last_approved_date);
    }

    return view('cn.tracking_upcn_approval', compact(
        'id_upcn',
        'upcn',
        'steps',
        'summary',
        'total_duration',
        'ae_action_date',
        'last_approved_date'
    ));
}

// ======================== END Halaman  Detail UPCN  =====================================
// ====
// ====
// ====
// ====
// ====
// ====
// ====
// ======================== (Halaman Revise) ================================================
    // ======================== (Simpan Revise UCN) ========================
    public function revise_ucn($id) {
        // alur logika:
        // 1. Mengambil data FormUCN berdasarkan id.
        // 2. Mengambil data detail produk dari tabel InformasiProdukHargadanCN.
        // 3. Menampilkan data ke halaman revise_ucn untuk diedit user.
        // kode logika di bawah ini
        $ucn = \App\Models\FormUCN::findOrFail($id);
        $ucn_informasi_produk_hargadan_cn = \App\Models\InformasiProdukHargadanCN::where('ucn_id', $id)->get();
        return view('cn.revise_ucn', compact('ucn', 'ucn_informasi_produk_hargadan_cn'));
    }
    // ======================== (Simpan Revise UPCN) ========================
    public function update_ucn(Request $request, $id) {
        // alur logika:
        // 1. Validasi seluruh input form usulan CN.
        // 2. Update data FormUCN (header) berdasarkan input terbaru dari form revise.
        // 3. Hapus seluruh data detail produk lama yang terkait dengan ucn_id ini.
        // 4. Simpan detail produk baru ke tabel InformasiProdukHargadanCN jika ada.
        // 5. Reset data approval lama, lalu insert approval baru untuk setiap role.
        // 6. Redirect ke halaman detail UCN dengan pesan sukses jika proses update berhasil.
        // kode logika di bawah ini
        $request->validate([
            'nomor_usulan' => 'required',
            'tanggal_pengajuan' => 'required|date',
            'nama_pelanggan' => 'required',
            'periode_awal' => 'required',
            'periode_akhir' => 'required',
            'penerima_nama' => 'required',
            'penerima_jabatan' => 'required',
            'penerima_nohp' => 'required',
            'alasan_pemberian_cn' => 'nullable',
        ]);
        // Update header UCN (ヘッダー更新/heda koushin)
        $formUcn = \App\Models\FormUCN::findOrFail($id);
        $formUcn->update([
            'no' => $request->nomor_usulan,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'nama_pelanggan' => $request->nama_pelanggan,
            'periode_awal' => $request->periode_awal,
            'periode_akhir' => $request->periode_akhir,
            'penerima_nama' => $request->penerima_nama,
            'penerima_jabatan' => $request->penerima_jabatan,
            'penerima_nohp' => $request->penerima_nohp,
            'alasan_pemberian_cn' => $request->alasan_pemberian_cn,
        ]);
        // Hapus data produk lama (古いデータ削除/furui deeta sakujo)
        \App\Models\InformasiProdukHargadanCN::where('ucn_id', $id)->delete();
        // Simpan data produk baru (新しいデータ保存/atarashii deeta hozon)
        if ($request->has('lob')) {
            $count = count($request->lob);
            for ($i = 0; $i < $count; $i++) {
                \App\Models\InformasiProdukHargadanCN::create([
                    'ucn_id' => $id,
                    'lob' => $request->lob[$i] ?? null,
                    'kode_produk' => $request->kode_produk[$i] ?? null,
                    'nama_produk' => $request->nama_produk[$i] ?? null,
                    'het' => $request->het[$i] ?? null,
                    'harga_khusus' => $request->harga_khusus[$i] ?? null,
                    'cn' => $request->cn[$i] ?? null,
                    'het_vs_hk' => $request->het_vs_hk[$i] ?? null,
                    'het_vs_harga_akhir' => $request->het_vs_harga_akhir[$i] ?? null,
                    'harga_akhir' => $request->harga_akhir[$i] ?? null,
                    'keterangan' => $request->keterangan[$i] ?? null,
                ]);
            }
        }

        // Reset approval: hapus semua approval lama 
        \App\Models\UCNApproval::where('ucn_id', $id)->delete();

        $ucnRoles = ['AE', 'AS', 'RAM', 'PE', 'SM', 'CGM'];
        foreach ($ucnRoles as $role) {
            // Ambil role ID dari table upcn_roles
            $roleId = DB::table('upcn_roles')->where('role', $role)->value('id');
            if ($roleId) {
                // Ambil user ID dari table upcn_role_user
                $userId = DB::table('upcn_role_user')->where('upcn_role_id', $roleId)->value('user_id');
                if ($userId) {
                    $status = 'Pending';
                    if ($role === 'AE') {
                        $status = 'Submitted';
                    }
                    \App\Models\UCNApproval::create([
                        'ucn_id' => $id,
                        'user_id' => $userId,
                        'role' => $role,
                        'status' => $status,
                        'note' => null,
                        'action_date' => now(),
                    ]);
                }
            }
        }

        //redirect (Kembali ke detail dengan pesan sukses)
        return redirect()->route('detail_ucn', ['id' => $id])->with('success', 'Data berhasil direvisi');
    }
    // ======================== (Halaman Revise UPCN) ========================
    public function revise_upcn($id) {
        // alur logika:
        // 1. Mengambil data FormUPCN berdasarkan id.
        // 2. Mengambil data detail UpcnSales yang terkait dengan upcn_id.
        // 3. Menampilkan data ke halaman revise_upcn untuk diedit user.
        // kode logika di bawah ini
        $upcn = \App\Models\FormUPCN::findOrFail($id);
        $salesRows = $upcn->upcn_sales()->get();
        // Kirim ke view revise_upcn
        return view('cn.revise_upcn', compact('upcn', 'salesRows'));
    }
    // ======================== (Simpan Revise UPCN) ========================
    public function update_upcn(Request $request, $id) {
        // alur logika:
        // 1. Validasi seluruh input form utama dan penerima (header & penerima) agar data wajib terisi.
        // 2. Update data FormUPCN (header) berdasarkan input terbaru dari form revise.
        // 3. Hapus seluruh data detail UpcnSales lama yang terkait dengan upcn_id ini (agar tidak ada sisa data lama).
        // 4. Loop seluruh baris sales yang dikirim dari form (dengan penamaan berurutan: tanggal_1, tanggal_2, dst).
        //    Setiap baris diambil datanya dan dimasukkan ke array $rows.
        // 5. Jika ada data baris sales, lakukan insert batch ke tabel UpcnSales (menyimpan detail baru hasil revisi).
        // 6. Redirect kembali ke halaman revise dengan pesan sukses jika proses update berhasil.
        // kode logika di bawah ini
        $request->validate([
            'sektor' => 'required',
            'nomeroutlet' => 'required',
            'namaoutlet' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
            'telp' => 'required',
            'cabang' => 'required',
            'namaas' => 'required',
            'namaae' => 'required',
            'rencanatransfer' => 'required',
            // PENERIMA validation
            'penerima_nama' => 'required',
            'penerima_bank' => 'required',
            'penerima_norek' => 'required',
            'penerima_jabatan' => 'required',
            'penerima_nohp' => 'required',
            'penerima_nominal_cn' => 'required',
        ]);
        // Update FormUPCN (ヘッダー更新/heda koushin)
        $formUpcn = \App\Models\FormUPCN::findOrFail($id);
        $formUpcn->update([
            'sektor' => $request->sektor,
            'nomeroutlet' => $request->nomeroutlet,
            'namaoutlet' => $request->namaoutlet,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'telp' => $request->telp,
            'cabang' => $request->cabang,
            'namaas' => $request->namaas,
            'namaae' => $request->namaae,
            'rencanatransfer' => $request->rencanatransfer,
            'penerima_nama' => $request->penerima_nama,
            'penerima_bank' => $request->penerima_bank,
            'penerima_norek' => $request->penerima_norek,
            'penerima_jabatan' => $request->penerima_jabatan,
            'penerima_nohp' => $request->penerima_nohp,
            'penerima_nominal_cn' => $request->penerima_nominal_cn,
        ]);
        // Hapus data UpcnSales lama (古いデータ削除/furui deeta sakujo)
        \App\Models\UpcnSales::where('upcn_id', $id)->delete();
        // Insert ulang UpcnSales (明細再登録/meisai sai-touroku)
        $rows = [];
        $i = 1;
        while ($request->has('tanggal_' . $i)) {
            $rows[] = [
                'upcn_id' => $id,
                'tanggal' => $request->input('tanggal_' . $i),
                'kode_produk' => $request->input('kode_produk_' . $i),
                'nama_produk' => $request->input('nama_produk_' . $i),
                'no_faktur' => $request->input('no_faktur_' . $i),
                'unit' => $request->input('unit_' . $i),
                'harga_khusus' => $request->input('harga_khusus_' . $i),
                'total_sales' => $request->input('total_sales_' . $i),
                'cn_per_unit' => $request->input('cn_per_unit_' . $i),
                'total_cn' => $request->input('total_cn_' . $i),
                'tanggal_lunas' => $request->input('tanggal_lunas_' . $i),
                'status_approval' => 'yes',
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $i++;
        }
        if (!empty($rows)) {
            \App\Models\UpcnSales::insert($rows);
        }
        // Reset approval: hapus semua approval lama 
        \App\Models\UPCNApproval::where('upcn_id', $id)->delete();
        $upcnRoles = ['AE', 'AS', 'RAM', 'MS', 'SSO', 'AR', 'PE', 'SM', 'CGM', 'FAM'];
        foreach ($upcnRoles as $role) {
            $roleId = \DB::table('upcn_roles')->where('role', $role)->value('id');
            if ($roleId) {
                $userId = \DB::table('upcn_role_user')->where('upcn_role_id', $roleId)->value('user_id');
                if ($userId) {
                    $status = $role === 'AE' ? 'Submitted' : 'Pending';
                    \App\Models\UPCNApproval::create([
                        'upcn_id' => $id,
                        'user_id' => $userId,
                        'role' => $role,
                        'status' => $status,
                        'note' => null,
                        'action_date' => now(),
                    ]);
                }
            }
        }
        return redirect()->route('detail_upcn', ['id' => $id])->with('success', ' (Data berhasil diupdate)');
    }
// ======================== (Halaman Revise) ================================================
// ====
// ====
// ====
// ====
// ====
// ====
// ====

// ini berada di web.php tolong buatkan form publisher
// Route::get('/publisher/form', [PublisherAuthController::class, 'form'])->name('cn.form');
// Route::post('/publisher/form', [PublisherAuthController::class, 'form'])->name('cn.form');
// public function store(Request $request)
// {
//     // alur logika:
//     // 1. Validasi input customer dan produk.
//     // 2. Generate header_id unik untuk order.
//     // 3. Simpan data customer ke tabel Customer.
//     // 4. Simpan detail produk ke tabel OrderDetail untuk setiap produk yang diinput.
//     // 5. Redirect kembali ke halaman form dengan pesan sukses jika proses simpan berhasil.
//     // kode logika di bawah ini
//     $request->validate([
//         'customername' => 'required',
//         'po_number' => 'required',
//         'products' => 'required|array',
//         'products.*.productname' => 'required|string',
//         'products.*.quantity' => 'required|integer|min:1',
//         'products.*.price' => 'required|numeric|min:0'
//     ]);

//     // 生成/Seisei (Generate) header_id
//     $header_id = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

//     // 保存/hozon (Menyimpan) data customer
//     $customer = Customer::create([
//         'header_id' => $header_id,
//         'customername' => $request->customername,
//         'po_number' => $request->po_number
//     ]);

//     // 保存/hozon (Menyimpan) data order details
//     foreach ($request->products as $product) {
//         OrderDetail::create([
//             'header_id' => $header_id,
//             'product_name' => $product['productname'],
//             'quantity' => $product['quantity'],
//             'price' => $product['price']
//         ]);
//     }

//     return redirect()->back()->with('success', '/Data ga hozon saremashita (Data berhasil disimpan)');
// }

    public function Dasbboard()
    {
        // ================= UCN logika button counter perlu persetujuan ================= 
         $role_order = ['AE', 'AS', 'RAM', 'PE', 'SM', 'CGM'];
         $currentUser = Auth::user();

         if ($currentUser) {
          $current_role = DB::table('upcn_role_user')
           ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
           ->where('upcn_role_user.user_id', $currentUser->id)
           ->pluck('upcn_roles.role')
           ->toArray();
         }
         $current_role = $current_role[0] ?? null;

         $pending_approvals = \DB::table('ucn_approval')
          ->where('role', $current_role)
          ->where('status', 'Pending')
          ->get();
         $UCN_counter_pending_by_current_role = 0;

         // menghitung Approval yang pending by ROLE
         // misal user login skrg adalah AS, maka mengecek apakah AE itu
         // statusnya selain Rejected dan Pending
         foreach ($pending_approvals as $approval) {
          $current_index = array_search($current_role, $role_order);
          if ($current_index === false || $current_index === 0) {
           continue;
          }
          $prev_role = $role_order[$current_index - 1];

          $prev_approval = \DB::table('ucn_approval')
           ->where('ucn_id', $approval->ucn_id)
           ->where('role', $prev_role)
           ->orderBy('id', 'desc')
           ->first();

          if ($prev_approval && !in_array($prev_approval->status, ['Pending', 'Rejected'])) {
           $UCN_counter_pending_by_current_role++;
          }
         }
        // ================= UCN logika button counter perlu persetujuan ================= 

        // ================= mengambil data UCNpendingbyROLE ========================
         $UCNpendingbyROLE = [];

         foreach ($pending_approvals as $approval) {
             $current_index = array_search($current_role, $role_order);
             if ($current_index === false || $current_index === 0) {
                 continue;
             }
             $prev_role = $role_order[$current_index - 1];

             $prev_approval = \DB::table('ucn_approval')
                 ->where('ucn_id', $approval->ucn_id)
                 ->where('role', $prev_role)
                 ->orderBy('id', 'desc')
                 ->first();

             if ($prev_approval && !in_array($prev_approval->status, ['Pending', 'Rejected'])) {
                 // Ambil data form_ucn yang sesuai
                 $form_ucn = \App\Models\FormUCN::select(
                         'form_ucn.id',
                         'form_ucn.no',
                         'form_ucn.tanggal_pengajuan',
                         'form_ucn.nama_pelanggan',
                         'form_ucn.penerima_nama'
                     )
                     ->where('form_ucn.id', $approval->ucn_id)
                     ->first();

                 if ($form_ucn) {
                     $UCNpendingbyROLE[] = $form_ucn;
                 }
             }
         }
        // ================= mengambil data UCNpendingbyROLE ========================

        // ================= UPCN Logika button counter perlu persetujuan ==============
        $upcn_role_order = ['AE','AS', 'RAM', 'MS', 'SSO','AR','PE', 'SM', 'CGM', 'FAM'];
        $currentUPCNRole = null;
        $UPCN_counter_pending_by_current_role = 0;

        if ($currentUser) {
            $currentUPCNRoleArr = DB::table('upcn_role_user')
                ->join('upcn_roles', 'upcn_role_user.upcn_role_id', '=', 'upcn_roles.id')
                ->where('upcn_role_user.user_id', $currentUser->id)
                ->pluck('upcn_roles.role')
                ->toArray();
            $currentUPCNRole = $currentUPCNRoleArr[0] ?? null;
        }

        $pending_upcn_approvals = \DB::table('upcn_approval')
            ->where('role', $currentUPCNRole)
            ->where('status', 'Pending')
            ->get();

        // menghitung Approval yang pending by ROLE untuk UPCN
        foreach ($pending_upcn_approvals as $approval) {
            $current_index = array_search($currentUPCNRole, $upcn_role_order);
            if ($current_index === false || $current_index === 0) {
                continue;
            }
            $prev_role = $upcn_role_order[$current_index - 1];

            $prev_approval = \DB::table('upcn_approval')
                ->where('upcn_id', $approval->upcn_id)
                ->where('role', $prev_role)
                ->orderBy('id', 'desc')
                ->first();

            if ($prev_approval && !in_array($prev_approval->status, ['Pending', 'Rejected'])) {
                $UPCN_counter_pending_by_current_role++;
            }
        }
        // ================= UPCN Logika button counter perlu persetujuan ==============

        // ================= mengambil data UPCNpendingbyROLE ========================
        $UPCNpendingbyROLE = [];
        foreach ($pending_upcn_approvals as $approval) {
            $current_index = array_search($currentUPCNRole, $upcn_role_order);
            if ($current_index === false || $current_index === 0) {
                continue;
            }
            $prev_role = $upcn_role_order[$current_index - 1];

            $prev_approval = \DB::table('upcn_approval')
                ->where('upcn_id', $approval->upcn_id)
                ->where('role', $prev_role)
                ->orderBy('id', 'desc')
                ->first();

            if ($prev_approval && !in_array($prev_approval->status, ['Pending', 'Rejected'])) {
                // Ambil data form_upcn yang sesuai
                $form_upcn = \App\Models\FormUPCN::select(
                        'form_upcns.id',
                        'form_upcns.tanggal_dibuat',
                        'form_upcns.namaoutlet',
                        'form_upcns.penerima_nama',
                        'form_upcns.penerima_nominal_cn'
                    )
                    ->where('form_upcns.id', $approval->upcn_id)
                    ->first();

                if ($form_upcn) {
                    $UPCNpendingbyROLE[] = $form_upcn;
                }
            }
        }
        // ================= mengambil data UPCNpendingbyROLE ========================









        // semua ucn tanpa filter
        $ucn_all = \App\Models\FormUCN::select('form_ucn.id', 'form_ucn.no', 'form_ucn.tanggal_pengajuan', 'form_ucn.nama_pelanggan', 'form_ucn.penerima_nama')
            ->get();
        $ucn_all_count = $ucn_all->count();

        // ========================== ucn diproses ==========================================
        $ucn_diproses = \App\Models\FormUCN::select('form_ucn.id', 'form_ucn.no', 'form_ucn.tanggal_pengajuan', 'form_ucn.nama_pelanggan', 'form_ucn.penerima_nama')
            ->join('ucn_approval', 'form_ucn.id', '=', 'ucn_approval.ucn_id')
            ->where('ucn_approval.status', 'Pending')
            ->whereNotIn('form_ucn.id', function($query) {
                $query->select('ucn_id')
                      ->from('ucn_approval')
                      ->where('status', 'Rejected');
            })
            ->get();
        $ucn_diproses_count = $ucn_diproses->unique('id')->count(); 

        // ========================== ucn ditolak ==========================================
        $ucn_ditolak = \App\Models\FormUCN::select('form_ucn.id', 'form_ucn.no', 'form_ucn.tanggal_pengajuan', 'form_ucn.nama_pelanggan', 'form_ucn.penerima_nama')
          ->join('ucn_approval', 'form_ucn.id', '=', 'ucn_approval.ucn_id')
          ->where('ucn_approval.status', 'Rejected')
          ->get();
        $ucn_ditolak_count = $ucn_ditolak->count();

        // ========================= ucn disetujui =========================================
        $ucn_disetujui = \App\Models\FormUCN::select('form_ucn.id', 'form_ucn.no', 'form_ucn.tanggal_pengajuan', 'form_ucn.nama_pelanggan', 'form_ucn.penerima_nama')
            ->join('ucn_approval', 'form_ucn.id', '=', 'ucn_approval.ucn_id')
            ->whereIn('ucn_approval.status', ['Approved', 'Submitted'])
            ->whereNotIn('form_ucn.id', function ($query) {
                $query->select('ucn_id')
                      ->from('ucn_approval')
                      ->whereIn('status', ['Pending', 'Rejected']);
            })
            ->get();
        $ucn_disetujui_count = $ucn_disetujui->unique('id')->count();

        // ========================== UPCN dibuat ===================================
        $upcn_dibuat = \App\Models\FormUPCN::select('form_upcns.id', 'form_upcns.tanggal_dibuat', 'form_upcns.namaoutlet', 'form_upcns.penerima_nama', 'form_upcns.penerima_nominal_cn')
            ->get();
        $upcn_dibuat_count = $upcn_dibuat->count();

        // =========================  UPCN diproses ==================================
        $upcn_diproses = \App\Models\FormUPCN::select(
              'form_upcns.id',
              'form_upcns.tanggal_dibuat',
              'form_upcns.namaoutlet',
              'form_upcns.penerima_nama',
              'form_upcns.penerima_nominal_cn'
          )
          ->join('upcn_approval', 'form_upcns.id', '=', 'upcn_approval.upcn_id')
          ->where('upcn_approval.status', 'Pending')
          ->whereNotIn('form_upcns.id', function($query) {
              $query->select('upcn_id')
                    ->from('upcn_approval')
                    ->where('status', 'Rejected');
          })
          ->get();
        // Hitung jumlah UPCN yang sedang diproses (dihitung unik berdasarkan id)
        $upcn_diproses_count = $upcn_diproses->unique('id')->count(); 

        // =========================  UPCN Ditolak ==================================
        $upcn_ditolak = \App\Models\FormUPCN::select('form_upcns.id', 'form_upcns.tanggal_dibuat', 'form_upcns.namaoutlet', 'form_upcns.penerima_nama', 'form_upcns.penerima_nominal_cn')
            ->join('upcn_approval', 'form_upcns.id', '=', 'upcn_approval.upcn_id')
            ->where('upcn_approval.status', 'Rejected')
            ->get();
        $upcn_ditolak_count = $upcn_ditolak->unique('id')->count();

        // =========================  UPCN Disetujui ==================================
        $upcn_disetujui = \App\Models\FormUPCN::select(
             'form_upcns.id',
             'form_upcns.tanggal_dibuat',
             'form_upcns.namaoutlet',
             'form_upcns.penerima_nama',
             'form_upcns.penerima_nominal_cn'
         )
         ->join('upcn_approval', 'form_upcns.id', '=', 'upcn_approval.upcn_id')
         ->whereIn('upcn_approval.status', ['Approved', 'Submitted'])
         ->whereNotIn('form_upcns.id', function ($query) {
             $query->select('upcn_id')
                   ->from('upcn_approval')
                   ->whereIn('status', ['Pending', 'Rejected']);
         })
         ->get();
        $upcn_disetujui_count = $upcn_disetujui->unique('id')->count();

        $ucn_activity = \App\Models\FormUCN::join('ucn_approval', 'form_ucn.id', '=', 'ucn_approval.ucn_id')
            ->select('form_ucn.id', 'form_ucn.no', 'ucn_approval.status', 'ucn_approval.role', 'ucn_approval.action_date')
            ->orderBy('ucn_approval.action_date', 'desc')
            ->limit(50)
            ->get();

        $upcn_activity = \App\Models\FormUPCN::join('upcn_approval', 'form_upcns.id', '=', 'upcn_approval.upcn_id')
            ->select('form_upcns.id', 'upcn_approval.status', 'upcn_approval.role', 'upcn_approval.action_date')
            ->orderBy('upcn_approval.action_date', 'desc')
            ->limit(50)
            ->get();

        
        // データをビューに渡す (Mengirim data ke view)
        return view('cn.dashboard', compact('UCN_counter_pending_by_current_role', 'UCNpendingbyROLE', 'upcn_dibuat_count', 'upcn_dibuat', 'upcn_disetujui_count', 
        'upcn_disetujui','upcn_ditolak_count','upcn_ditolak', 'upcn_diproses', 'upcn_diproses_count', 
        'ucn_diproses', 'ucn_diproses_count', 'ucn_ditolak', 'ucn_ditolak_count', 'ucn_disetujui', 
        'ucn_disetujui_count', 'ucn_all', 'ucn_all_count', 'ucn_activity', 'upcn_activity',
        'UPCN_counter_pending_by_current_role', 'UPCNpendingbyROLE'));
    }
}