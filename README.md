# SIMPEG — Sistem Informasi Kepegawaian

Aplikasi web **Sistem Informasi Kepegawaian (SIMPEG)** berbasis **Laravel 10** yang dirancang dengan arsitektur multi-role, manajemen data personalia, alur transaksi evaluasi kinerja berjenjang, serta pelaporan rekapitulasi yang dapat diunduh dalam format PDF.

Repositori GitHub: https://github.com/Desta05/sistem-kepegawaian

---

## Pembagian Tugas & Modul (Full-Stack per Modul)

Setiap anggota tim mengerjakan alur penuh (**Route → Controller → Form Request → Policy/Service → Model → Blade View**) pada modul masing-masing melalui branch terpisah yang digabungkan ke `main` melalui Pull Request:

| Anggota | Branch | Modul yang Dikerjakan |
| :--- | :--- | :--- |
| **Desta Mufrianto** | `desta` | Autentikasi Laravel Breeze (3 role), `RoleMiddleware`, `EmployeePolicy`, Master Departemen (CRUD), Master Jabatan (CRUD), Manajemen Data Pegawai (CRUD + `DB::transaction()` + Upload Foto & File SK), Halaman Profil Saya (Employee & Manager), Dashboard Ringkasan per Role, dan Desain UI & Animasi |
| **Vinia** | `vinia` | Master Kriteria Evaluasi (CRUD), Transaksi Evaluasi Kinerja Berjenjang (Pengajuan → Penilaian/Revisi Manajer → Verifikasi HR), `EvaluationService` (perhitungan skor berbobot & grade), `PerformanceEvaluationPolicy`, Soft Deletes & Restore Arsip Evaluasi, serta Laporan Rekapitulasi (Filter Tanggal & Status + Export PDF) |

---

## Fitur Utama

### 1. Multi-Role & Hak Akses
- **HR (`hr`):**
  - Dashboard statistik pegawai, departemen, jabatan, akses cepat departemen, dan daftar pegawai terbaru.
  - CRUD Master Departemen, Master Jabatan, dan Data Pegawai (termasuk pembuatan akun login + upload foto profil & dokumen SK).
  - CRUD Master Kriteria Evaluasi Kinerja beserta bobot nilai.
  - Verifikasi akhir evaluasi kinerja (Setujui / Tolak), serta arsip & pemulihan data evaluasi (*Soft Deletes*).
  - Laporan rekapitulasi evaluasi seluruh departemen + Export PDF.
- **Manajer (`manager`):**
  - Dashboard ringkasan profil kepegawaian.
  - Melihat & memperbarui data pribadi (telepon, alamat, foto) pada halaman **Profil Saya**.
  - Menilai pengajuan evaluasi kinerja pegawai di departemen yang sama atau mengembalikan untuk revisi.
  - Laporan rekapitulasi evaluasi departemen sendiri + Export PDF.
- **Pegawai (`employee`):**
  - Dashboard ringkasan profil kepegawaian.
  - Melihat & memperbarui data pribadi pada halaman **Profil Saya**.
  - Mengajukan evaluasi kinerja mandiri (*self-assessment*) beserta unggahan dokumen bukti kerja, serta merevisi pengajuan jika diminta oleh Manajer.

### 2. Alur Transaksi Evaluasi Kinerja Berjenjang
`Diajukan (submitted)` → `Dinilai Manajer (reviewed)` atau `Perlu Revisi (revision)` → `Disetujui HR (approved)` / `Ditolak HR (rejected)`

---

## Standar Teknis Laravel yang Diterapkan

- **7 Tabel Berelasi (Migrations & Seeders):** `users`, `departments`, `positions`, `employees`, `evaluation_criteria`, `performance_evaluations`, dan tabel pivot `evaluation_scores` (mencakup relasi **One-to-Many** dan **Many-to-Many**).
- **Eager Loading (`with()`):** Diterapkan pada daftar pegawai, dashboard, daftar evaluasi, dan laporan untuk mencegah *N+1 Query*.
- **Soft Deletes:** Diterapkan pada tabel transaksi utama `performance_evaluations` lengkap dengan fitur lihat arsip & restore.
- **Clean Code:** Seluruh validasi input menggunakan **Form Request Validation** (`app/Http/Requests/`), logika perhitungan skor berbobot & penentuan grade dipisahkan ke **Service Class** (`app/Services/EvaluationService.php`), dan seluruh tampilan menggunakan **Blade Components** (`<x-app-layout>`, `<x-guest-layout>`, `<x-flash-message>`).
- **Keamanan Aplikasi:** Autentikasi **Laravel Breeze**, pembatasan akses per role via **Middleware** (`RoleMiddleware`), dan proteksi kepemilikan data via **Laravel Policies** (`EmployeePolicy` & `PerformanceEvaluationPolicy`) sehingga pengguna tidak dapat memanipulasi ID pada URL untuk mengakses data orang lain (`403 Forbidden`).
- **Integritas Data & File:** Menggunakan `DB::transaction()` saat menyimpan data lintas tabel dan **Laravel Storage** (`Storage::disk('public')` + `storage:link`) untuk unggahan foto profil, file SK, dan bukti kinerja.

---

## Kebutuhan Sistem (Prasyarat)

- **PHP** >= 8.1 (dengan ekstensi standar Laravel: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- **Composer** >= 2.x
- **Node.js** >= 18.x & **NPM**
- **MySQL** / MariaDB (misalnya via Laragon atau XAMPP)

---

## Panduan Instalasi

1. **Clone repositori ini:**
   ```bash
   git clone https://github.com/Desta05/sistem-kepegawaian.git
   cd sistem-kepegawaian
   ```

2. **Install dependensi PHP (Composer):**
   ```bash
   composer install
   ```

3. **Install dependensi Frontend & build asset:**
   ```bash
   npm install
   npm run build
   ```

4. **Salin file konfigurasi `.env` dan generate application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Di Windows PowerShell dapat menggunakan `copy .env.example .env`)*

5. **Konfigurasi database pada file `.env`:**
   Pastikan MySQL sudah berjalan, buat database baru bernama `sistem_kepegawaian`, lalu sesuaikan bagian berikut di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sistem_kepegawaian
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Buat symbolic link storage untuk file upload:**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan migrasi dan seeder (data contoh & akun demo):**
   ```bash
   php artisan migrate:fresh --seed
   ```

8. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di: `http://127.0.0.1:8000` (atau via virtual host Laragon seperti `http://sistem-kepegawaian.test`).

---

## Akun Login Pengujian (Demo Accounts)

Seeder otomatis membuat akun siap pakai untuk setiap role. Seluruh akun pengujian menggunakan password yang sama: **`password`**.

| Role | Nama | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **HR** | Rina Kartika (HR) | `hr@kantor.com` | `password` | Akses penuh Master Data, Pegawai, Kriteria, Verifikasi Evaluasi, & Laporan PDF |
| **Manajer** | Budi Santoso | `manajer@kantor.com` | `password` | Profil Saya, Penilaian Evaluasi Departemen IT, & Laporan PDF Departemen |
| **Pegawai** | Desta Mufrianto | `pegawai@kantor.com` | `password` | Profil Saya & Pengajuan / Revisi Evaluasi Kinerja (Departemen IT) |

**Akun pegawai tambahan (untuk pengujian isolasi data & policy):**
- `siti@kantor.com` — Password: `password` (Role: `employee`, Departemen: Keuangan & Akuntansi)
- `andi@kantor.com` — Password: `password` (Role: `employee`, Departemen: Operasional)

---

## Menjalankan Pengujian Otomatis (Automated Tests)

Aplikasi dilengkapi unit test dan feature test untuk memverifikasi autentikasi, CRUD, transaksi, upload file, perhitungan skor, export PDF, serta proteksi `RoleMiddleware` & `Policy`:

```bash
php artisan test --filter="SimpegModuleTest|PerformanceEvaluationModuleTest|EvaluationServiceTest"
```

*(Setelah menjalankan test, jalankan kembali `php artisan migrate:fresh --seed` apabila pengujian menggunakan database lokal yang sama.)*
