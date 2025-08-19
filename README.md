# Sistem Aplikasi Credit Note (CN) - Dokumentasi Lengkap

## 📋 Deskripsi Sistem

Sistem Aplikasi Credit Note (CN) adalah aplikasi web berbasis Laravel yang mengelola proses pengajuan dan approval dokumen Credit Note dalam dua jenis utama:
- **UCN (Usulan Credit Note)** - Dokumen usulan pemberian CN
- **UPCN (Usulan Pencairan Credit Note)** - Dokumen usulan pencairan CN

## 🏗️ Arsitektur Sistem

### Framework & Teknologi
- **Backend**: Laravel 10.x
- **Frontend**: Bootstrap 5, jQuery, Font Awesome
- **Database**: MySQL
- **Template Engine**: Blade
- **Authentication**: Laravel Breeze

### Struktur Database
```
├── users                           # Tabel pengguna sistem
├── upcn_roles                      # Master data role/jabatan
├── upcn_role_user                  # Relasi user dengan role
├── form_ucn                        # Data form UCN
├── ucn_approval                    # Data approval UCN
├── form_upcns                      # Data form UPCN
├── upcn_approval                   # Data approval UPCN
├── upcn_sales                      # Detail sales UPCN
├── informasi_produk_harga_dan_cn   # Informasi produk dan harga CN
└── approval_statuses               # Master status approval

```

## 👥 Sistem Role & Hierarki Approval

### Role yang Tersedia
1. **AE (Account Executive)** -              Pembuat dokumen UCN/UPCN
2. **AS (Area Sales)** -                     Approver
3. **RAM (Regional Account Manager)** -      Approver
4. **PE (Product Executive)** -              Approver
5. **SM (Sales Manager)** -                  Approver
6. **CGM (Commercial General Manager)**      Final Approver UCN
7. **MS (Marketing Supervisor)** -           Approver
8. **SSO (Senior Sales Officer)** -          Approver
9. **AR (Account Receivable)** -             Approver
10. **FAM (Finance & Accounting Manager)** - Final Approver UPCN

### Hierarki urutan Approval
```
UCN: AE → AS → RAM → PE → SM → CGM (Final)
UPCN: AE → AS → RAM → MS → SSO → AR → PE → SM → CGM → FAM (Final)
```

## 📊 Fitur Utama

### 1. Dashboard
- **Statistik Real-time**: Menampilkan jumlah dokumen berdasarkan status
- **Activity Log**: Riwayat aktivitas approval terbaru
- **Visual Feedback**: 
  - 🟢 Hijau: Approval final (CGM untuk UCN, FAM untuk UPCN)
  - 🔴 Merah: Status rejected
  - ⚪ Default: Status lainnya
- **Role-based Access**: isi Dashboard berbeda untuk setiap role

### 2. Form UCN (Usulan Credit Note)
- **Input Data**: Informasi pelanggan, periode, dan alasan pemberian CN
- **Auto-numbering**: Sistem generate nomor UCN otomatis
- **Validation**: Validasi input wajib dan format data
- **Role Restriction**: Hanya AE yang dapat membuat UCN

### 3. Form UPCN (Usulan Pencairan Credit Note)
- **Input Data**: Informasi outlet, penerima, dan detail sales
- **Dynamic Sales**: Form dinamis untuk input multiple sales data
- **Calculation**: Auto-calculate total CN berdasarkan input
- **Role Restriction**: Hanya AE yang dapat membuat UPCN

### 4. Monitoring & Tracking
- **Monitor UCN**: Daftar semua UCN dengan filter status
- **Monitor UPCN**: Daftar semua UPCN dengan filter status
- **Detail View**: Tampilan detail lengkap dokumen
- **Tracking Approval**: Riwayat lengkap proses approval

### 5. Approval System
- **Multi-level Approval**: Sistem approval bertingkat
- **Status Management**: Pending → Submitted → Approved/Rejected
- **Note System**: Approver dapat memberikan catatan
- **Auto-notification**: Notifikasi untuk dokumen yang perlu approval

### 6. Print & Export
- **PDF Generation**: Generate dokumen dalam format PDF
- **Print Preview**: Preview sebelum print
- **Template Design**: Template dokumen yang profesional

### 7. Revision System
- **Revision UCN**: AE dapat revisi UCN yang ditolak
- **Revision UPCN**: AE dapat revisi UPCN yang ditolak
- **Version Control**: Tracking perubahan dokumen

## 🔄 Alur Kerja Sistem

### Alur UCN
1. **AE** membuat form UCN
2. Sistem generate nomor UCN otomatis
3. UCN masuk ke approval queue
4. **AS → RAM → PE → SM → CGM** melakukan approval
5. Jika **CGM** approve → UCN selesai (hijau)
6. Jika ada yang reject → UCN kembali ke AE untuk revisi

### Alur UPCN
1. **AE** membuat form UPCN
2. Sistem generate nomor UPCN otomatis
3. UPCN masuk ke approval queue
4. **AS → RAM → MS → SSO → AR → PE → SM → CGM → FAM** melakukan approval
5. Jika **FAM** approve → UPCN selesai (hijau)
6. Jika ada yang reject → UPCN kembali ke AE untuk revisi

## 🎨 UI/UX Features

### Responsive Design
- **Mobile-first**: Optimized untuk mobile dan tablet
- **Flexible Layout**: Adaptif untuk berbagai ukuran layar
- **Touch-friendly**: Interface yang mudah digunakan di touch device

### Visual Feedback
- **Color Coding**: 
  - Hijau: Approval final
  - Merah: Rejected
  - Kuning: Pending/Processing
- **Animation**: Smooth transitions dan hover effects
- **Loading States**: Indikator loading untuk operasi async

### Interactive Elements
- **Hover Effects**: Feedback visual saat hover
- **Click Animations**: Efek saat klik/tap
- **Modal Dialogs**: Popup untuk detail informasi
- **Collapsible Sections**: Bagian yang dapat di-collapse

## 🔐 Security & Access Control

### Authentication
- **Laravel Breeze**: Sistem login/logout
- **Session Management**: Manajemen session yang aman
- **Password Protection**: Enkripsi password

### Authorization
- **Role-based Access**: Akses berdasarkan role
- **Route Protection**: Middleware untuk proteksi route
- **Data Isolation**: User hanya dapat akses data sesuai role

### Data Protection
- **Input Validation**: Validasi input untuk mencegah injection
- **CSRF Protection**: Proteksi Cross-Site Request Forgery
- **SQL Injection Prevention**: Prepared statements

## 📱 Mobile Optimization

### Responsive Breakpoints
- **Desktop**: > 1200px
- **Tablet**: 768px - 1199px
- **Mobile**: < 767px

### Mobile Features
- **Touch Navigation**: Sidebar yang dapat di-swipe
- **Optimized Forms**: Form yang mudah diisi di mobile
- **Fast Loading**: Optimized assets untuk mobile

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.1+
- Composer
- MySQL 8.0+
- Node.js & NPM

### Installation Steps
```bash
# 1. Clone repository
git clone [repository-url]
cd rental_buku

# 2. Install dependencies
composer install
npm install

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Database setup
php artisan migrate
php artisan db:seed

# 5. Start development server
php artisan serve
```

### Database Seeding
```bash
# Seed roles dan user default
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=UserSeeder
```

## 🔧 Configuration

### Environment Variables
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=root
DB_PASSWORD=

APP_NAME="Sistem CN"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

### File Permissions
```bash
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```


## 🐛 Troubleshooting
### Common Issues
1. **Permission Denied**: Check file permissions
2. **Database Connection**: Verify database credentials
3. **Route Not Found**: Clear route cache
4. **Session Issues**: Clear session cache

### Debug Commands
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Regenerate autoload
composer dump-autoload

# Check application status
php artisan about
```

## 📝 API Documentation

### Endpoints
- `GET /cn/dashboard` - Dashboard utama
- `GET /cn/form-usulan-cn` - Form UCN
- `POST /cn/store-usulan-cn` - Simpan UCN
- `GET /cn/form-pencairan-cn` - Form UPCN
- `POST /cn/store-upcn` - Simpan UPCN
- `POST /cn/ucn/approval/approve` - Approve UCN
- `POST /cn/ucn/approval/reject` - Reject UCN
- `POST /cn/upcn/approval/approve` - Approve UPCN
- `POST /cn/upcn/approval/reject` - Reject UPCN

## 📁 Struktur File & Fungsi

### Controllers
```
app/Http/Controllers/
├── CN_PageController.php          # Controller utama - Dashboard, Form, Monitor
├── CN_UCNApproval.php            # Controller approval UCN
├── CN_UPCNApproval.php           # Controller approval UPCN
├── CN_UCNPrint.php               # Controller print PDF UCN
├── CN_UPCNPrint.php              # Controller print PDF UPCN
└── ProfileController.php          # Controller profile user
```

### Views (Blade Templates)
```
resources/views/cn/
├── dashboard.blade.php            # Dashboard utama dengan statistik
├── sidebar.blade.php              # Sidebar navigation
├── form_usulancn.blade.php        # Form pembuatan UCN
├── form_pencairancn.blade.php     # Form pembuatan UPCN
├── monitor_ucn.blade.php          # Halaman monitoring UCN
├── monitor_upcn.blade.php         # Halaman monitoring UPCN
├── detail_ucn.blade.php           # Detail view UCN
├── detail_upcn.blade.php          # Detail view UPCN
├── tracking_ucn_approval.blade.php # Tracking approval UCN
├── tracking_upcn_approval.blade.php # Tracking approval UPCN
├── revise_ucn.blade.php           # Form revisi UCN
├── revise_upcn.blade.php          # Form revisi UPCN
├── print_ucn.blade.php            # Template print UCN
└── print_upcn.blade.php           # Template print UPCN
```

### Database Migrations
```
database/migrations/
├── 2025_06_23_070806_create_users_table.php           # Tabel users
├── 2025_06_23_071121_create_upcn_roles_table.php      # Tabel roles
├── 2025_06_23_071923_create_upcn_role_user_table.php  # Relasi user-role
├── 2025_06_25_024934_create_form_u_c_n_s_table.php    # Tabel form UCN
├── 2025_06_25_071444_create_u_c_n_approvals_table.php # Tabel approval UCN
├── 2025_06_20_020660_create_form_upcns_table.php      # Tabel form UPCN
├── 2025_07_01_025201_create_u_p_c_n_approvals_table.php # Tabel approval UPCN
└── 2025_06_19_075320_create_upcn_sales_table.php      # Tabel detail sales UPCN
```

### Routes
```
routes/web.php
├── /cn/dashboard                  # Dashboard utama
├── /cn/form-usulan-cn            # Form UCN
├── /cn/form-pencairan-cn         # Form UPCN
├── /cn/monitor-ucn               # Monitor UCN
├── /cn/monitor-upcn              # Monitor UPCN
├── /cn/detail-ucn/{id}           # Detail UCN
├── /cn/detail-upcn/{id}          # Detail UPCN
├── /cn/tracking-ucn-approval/{id} # Tracking UCN
├── /cn/tracking-upcn-approval/{id} # Tracking UPCN
├── /cn/revise-ucn/{id}           # Revisi UCN
├── /cn/revise-upcn/{id}          # Revisi UPCN
├── /cn/print-ucn/{id}            # Print UCN
└── /cn/print-upcn/{id}           # Print UPCN
```

### Key Functions di CN_PageController.php
```php
// Dashboard & Monitoring
Dashboard()                    # Dashboard utama dengan statistik
monitor_ucn()                  # Monitor daftar UCN
monitor_upcn()                 # Monitor daftar UPCN

// Form Management
form_usulancn()               # Tampilkan form UCN
store_usulancn()              # Simpan data UCN
form()                        # Tampilkan form UPCN
store_upcn()                  # Simpan data UPCN

// Detail & Tracking
detail_ucn($id)               # Detail view UCN
detail_upcn($id)              # Detail view UPCN
detail_track_ucn_approval($id) # Tracking approval UCN
detail_track_upcn_approval($id) # Tracking approval UPCN

// Revision
revise_ucn($id)               # Form revisi UCN
update_ucn($id)               # Update data UCN
revise_upcn($id)              # Form revisi UPCN
update_upcn($id)              # Update data UPCN
```

### Database Tables & Relationships
```sql
-- Users & Roles
users (id, name, email, password)
upcn_roles (id, role) 
upcn_role_user (user_id, upcn_role_id)

-- UCN Tables
form_ucn (id, no, tanggal_pengajuan, nama_pelanggan, ...)
ucn_approval (id, ucn_id, user_id, role, status, note, action_date)

-- UPCN Tables  
form_upcns (id, tanggal_dibuat, namaoutlet, penerima_nama, ...)
upcn_approval (id, upcn_id, user_id, role, status, note, action_date)
upcn_sales (id, upcn_id, tanggal, kode_produk, nama_produk, ...)
```

### CSS Classes untuk Visual Feedback
```css
/* Dashboard Cards */
.dashboard-card              # Card statistik dashboard
.dashboard-pulse             # Animasi pulse untuk notifikasi

/* Activity Table */
.activity-row                # Baris aktivitas normal
.activity-row-rejected       # Baris aktivitas ditolak (merah)
.activity-row-approved       # Baris aktivitas final approval (hijau)

/* Modal & Components */
.custom-modal-overlay        # Overlay modal
.custom-modal-content        # Content modal
```

### JavaScript Functions
```javascript
// Dashboard Animations
setupModal()                 # Setup modal untuk dashboard cards
dashboardPulse()             # Animasi pulse untuk notifikasi

// Activity Table
ucn-activity-row click       # Click handler untuk UCN activity
activity-row click           # Click handler untuk UPCN activity

// Sidebar
sidebar hover effects         # Hover effects untuk sidebar
mobile navigation            # Mobile navigation toggle
```

### Environment Variables yang Diperlukan
```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=

# Application
APP_NAME="Sistem CN"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Session & Cache
SESSION_DRIVER=file
CACHE_DRIVER=file
```

### Middleware yang Digunakan
```php
// Route Protection
auth                        # Authentication check
ae.role                     # AE role check untuk form creation

// File Locations
app/Http/Middleware/        # Custom middleware
```

### Assets & Dependencies
```
public/assets/
├── css/                    # Bootstrap, custom CSS
├── js/                     # jQuery, custom JS
├── img/                    # Images, icons
└── fonts/                  # Font files

package.json                # Node.js dependencies
composer.json               # PHP dependencies
```

---

**Version**: 1.0.0  
**Last Updated**: July 2025  
**Maintainer**: AHD KALBE Development Team

