# RS Sistem Parkir

Aplikasi manajemen parkir berbasis web yang dibangun menggunakan Laravel dan Filament. Project ini ditujukan untuk membantu pengelolaan data pengguna, jenis kendaraan, tarif, area parkir, kendaraan, transaksi parkir, dan riwayat aktivitas.

## Daftar Isi

- [Fitur dan modul](#fitur-dan-modul)
- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Instalasi dan menjalankan project](#instalasi-dan-menjalankan-project)
- [Konfigurasi database](#konfigurasi-database)
- [Perintah Artisan yang berguna](#perintah-artisan-yang-berguna)
- [Struktur direktori](#struktur-direktori)
- [Gambaran database](#gambaran-database)
- [Workflow sistem](#workflow-sistem)
- [Mind mapping](#mind-mapping)
- [Troubleshooting](#troubleshooting)
- [Pengembangan selanjutnya](#pengembangan-selanjutnya)

## Fitur dan modul

Modul inti yang menjadi cakupan sistem:

1. **Pengguna** — pengelolaan akun dan autentikasi.
2. **Jenis kendaraan** — pengelompokan kendaraan, misalnya motor dan mobil.
3. **Tarif** — penyimpanan aturan biaya parkir berdasarkan jenis kendaraan.
4. **Area parkir** — pengelolaan area yang digunakan untuk parkir.
5. **Kendaraan** — penyimpanan identitas kendaraan, termasuk nomor polisi.
6. **Transaksi** — pencatatan kendaraan masuk dan keluar, durasi, serta biaya.
7. **Log aktivitas** — pencatatan aktivitas pengguna untuk kebutuhan penelusuran.

Ketersediaan setiap operasi (tambah, lihat, ubah, hapus, ekspor, dan sebagainya) bergantung pada implementasi resource, page, policy, dan action di source code.

## Teknologi

| Komponen | Versi / teknologi |
|---|---|
| Bahasa backend | PHP `^8.3` |
| Framework | Laravel `^13.17` |
| Admin panel | Filament `^5.0` |
| Database | MySQL (disarankan) |
| Frontend build | Vite |
| Dependency PHP | Composer |
| Dependency JavaScript | NPM |

Versi paket mengikuti constraint pada `composer.json`. Gunakan versi PHP yang memenuhi kebutuhan seluruh dependency.

## Persyaratan

Pastikan perangkat sudah memiliki:

- PHP 8.3 atau lebih baru dan ekstensi PHP yang dibutuhkan dependency.
- Composer.
- MySQL dan web server lokal, misalnya Laragon.
- Node.js dan NPM.
- Git (untuk clone repository).
- Browser modern.

**Penting untuk Windows/Laragon:** pastikan terminal menggunakan PHP yang sama dengan PHP yang dipakai Laragon. Periksa dengan `where php`, `php -v`, dan `php --ini`. Jika Composer gagal karena `ext-zip`, aktifkan ekstensi ZIP pada `php.ini` yang benar, kemudian buka terminal baru dan periksa dengan `php -m`.

## Instalasi dan menjalankan project

### 1. Clone repository

Buka terminal (Git Bash, CMD, atau terminal Laragon), lalu jalankan:

```bash
cd C:/laragon/www
git clone https://github.com/tegaradisaputra/RS_sistem_parkir.git
cd RS_sistem_parkir
```

Jika folder project sudah tersedia, cukup masuk ke folder tersebut:

```bash
cd C:/laragon/www/RS_sistem_parkir
```

### 2. Install dependency PHP

```bash
composer install
```

Jangan menghapus `composer.lock`; file tersebut menjaga versi dependency agar instalasi konsisten.

### 3. Siapkan file environment

Git Bash:

```bash
cp .env.example .env
```

CMD:

```cmd
copy .env.example .env
```

Jika `.env` sudah ada dan berisi konfigurasi lokal, jangan menimpanya.

### 4. Buat database MySQL

Buat database kosong melalui phpMyAdmin atau MySQL. Contoh nama database:

```sql
CREATE DATABASE rs_sistem_parkir;
```

### 5. Atur koneksi database

Buka file `.env`, kemudian sesuaikan bagian berikut dengan konfigurasi MySQL lokal:

```env
APP_NAME="RS Sistem Parkir"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rs_sistem_parkir
DB_USERNAME=root
DB_PASSWORD=
```

Nama database, username, dan password harus sesuai dengan konfigurasi MySQL di komputer masing-masing. Jangan mengunggah `.env` yang berisi kredensial ke GitHub.

### 6. Generate application key

```bash
php artisan key:generate
```

### 7. Jalankan migration

```bash
php artisan migrate
```

Jika project menyediakan seeder yang memang diperlukan:

```bash
php artisan db:seed
```

Jalankan seeder hanya setelah memeriksa isi `database/seeders`, karena seeder dapat membuat akun atau data contoh. Jangan menggunakan `migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus tabel lalu membuatnya kembali.

### 8. Install dependency frontend dan build asset

```bash
npm install
npm run build
```

Untuk pengembangan frontend, gunakan terminal terpisah:

```bash
npm run dev
```

### 9. Jalankan aplikasi

```bash
php artisan serve
```

Buka alamat:

```text
http://127.0.0.1:8000
```

Jika aplikasi menggunakan Filament dengan panel ID `admin` dan path `admin`, halaman panel biasanya berada di:

```text
http://127.0.0.1:8000/admin
```

Alamat panel dan mekanisme login harus mengikuti konfigurasi `AdminPanelProvider` serta route aktual project.

## Konfigurasi database

Entitas bisnis utama yang tercakup dalam skema project:

| Tabel | Kegunaan |
|---|---|
| `users` | Akun pengguna |
| `jenis_kendaraans` | Master jenis kendaraan |
| `tarifs` | Master tarif parkir |
| `area_parkirs` | Master area parkir |
| `kendaraans` | Data kendaraan |
| `transaksis` | Riwayat proses parkir dan pembayaran |
| `log_aktivitas` | Riwayat aktivitas pengguna |

Relasi konseptual:

- `users` memiliki banyak `transaksis`.
- `users` memiliki banyak `log_aktivitas`.
- `jenis_kendaraans` memiliki banyak `kendaraans`.
- `jenis_kendaraans` berhubungan dengan `tarifs`.
- `kendaraans` memiliki banyak `transaksis`.
- `tarifs` memiliki banyak `transaksis`.
- `area_parkirs` memiliki banyak `transaksis`.

Relasi tersebut perlu dicocokkan dengan foreign key pada migration. Tabel infrastruktur Laravel seperti `migrations`, `cache`, `jobs`, dan `sessions` bukan entitas bisnis utama sistem parkir.

## Perintah Artisan yang berguna

```bash
# Melihat daftar route
php artisan route:list

# Melihat route panel Filament
php artisan route:list --path=admin

# Melihat status migration
php artisan migrate:status

# Membersihkan cache konfigurasi
php artisan optimize:clear

# Memeriksa daftar command
php artisan list

# Menjalankan test
php artisan test
```

## Struktur direktori

```text
RS_sistem_parkir/
├── app/
│   ├── Filament/       # Panel, resources, pages, widgets Filament
│   ├── Http/           # Controller, middleware, request
│   ├── Models/         # Model Eloquent
│   └── Providers/      # Service dan panel provider
├── bootstrap/          # Bootstrap aplikasi Laravel
├── config/             # Konfigurasi aplikasi
├── database/
│   ├── factories/      # Factory data pengujian
│   ├── migrations/     # Struktur tabel
│   └── seeders/        # Data awal
├── public/             # Entry point dan asset publik
├── resources/
│   ├── css/
│   ├── js/
│   └── views/          # Blade views
├── routes/             # Definisi route
├── storage/            # Log, cache, file aplikasi
├── tests/              # Pengujian
├── .env.example        # Contoh konfigurasi environment
├── artisan             # CLI Laravel
├── composer.json       # Dependency PHP
├── package.json        # Dependency frontend
└── vite.config.js      # Konfigurasi Vite
```

## Workflow sistem

### A. Persiapan data oleh pengelola

1. Pengelola masuk ke aplikasi.
2. Pengelola menyiapkan data jenis kendaraan.
3. Pengelola menentukan tarif untuk jenis kendaraan.
4. Pengelola menyiapkan area parkir.
5. Pengelola mengelola akun pengguna sesuai kebutuhan operasional.

### B. Kendaraan masuk

1. Petugas membuka menu transaksi/kendaraan masuk.
2. Petugas memasukkan atau memilih identitas kendaraan.
3. Sistem memvalidasi data kendaraan.
4. Sistem mencatat waktu masuk dan relasi area parkir.
5. Sistem membuat transaksi dengan status aktif/berlangsung.
6. Aktivitas dicatat jika mekanisme log diterapkan pada proses tersebut.

### C. Kendaraan keluar dan pembayaran

1. Petugas mencari transaksi kendaraan yang masih berlangsung.
2. Sistem menampilkan data kendaraan dan waktu masuk.
3. Petugas memproses kendaraan keluar.
4. Sistem mencatat waktu keluar.
5. Sistem menghitung durasi parkir.
6. Sistem mengambil tarif yang sesuai.
7. Sistem menghitung total pembayaran sesuai aturan tarif aplikasi.
8. Sistem menyimpan durasi, total pembayaran, dan status transaksi selesai.
9. Petugas menyelesaikan pembayaran dan memberikan bukti transaksi jika fitur tersebut tersedia.

### D. Pemantauan dan riwayat

1. Pengelola melihat data transaksi.
2. Pengelola meninjau aktivitas pengguna melalui log.
3. Data transaksi dapat digunakan sebagai dasar rekapitulasi sesuai fitur laporan yang tersedia.

### Diagram workflow

```mermaid
flowchart TD
    A([Mulai]) --> B[Login]
    B --> C{Autentikasi berhasil?}
    C -- Tidak --> B
    C -- Ya --> D[Dashboard]
    D --> E[Persiapan master data]
    E --> E1[Jenis kendaraan]
    E --> E2[Tarif]
    E --> E3[Area parkir]
    E --> E4[Data pengguna]
    D --> F[Petugas: kendaraan masuk]
    F --> G[Validasi data kendaraan]
    G --> H[Catat waktu masuk dan area]
    H --> I[Transaksi berlangsung]
    I --> J[Petugas: kendaraan keluar]
    J --> K[Catat waktu keluar]
    K --> L[Hitung durasi dan biaya]
    L --> M[Simpan pembayaran dan status selesai]
    M --> N[Riwayat transaksi]
    D --> O[Log aktivitas]
    N --> P([Selesai])
    O --> P
```

## Mind mapping

```mermaid
mindmap
  root((RS Sistem Parkir))
    Pengguna
      Login dan autentikasi
      Hak akses
      Manajemen akun
    Master Data
      Jenis Kendaraan
      Tarif Parkir
      Area Parkir
      Data Kendaraan
    Operasional Parkir
      Kendaraan Masuk
        Identifikasi kendaraan
        Catat waktu masuk
        Pilih area
      Kendaraan Keluar
        Cari transaksi aktif
        Catat waktu keluar
        Hitung durasi
        Hitung biaya
      Pembayaran
        Simpan total
        Selesaikan transaksi
    Monitoring
      Dashboard
      Riwayat Transaksi
      Log Aktivitas
    Database
      Users
      Jenis Kendaraan
      Tarif
      Area Parkir
      Kendaraan
      Transaksi
      Log Aktivitas
    Teknologi
      PHP
      Laravel
      Filament
      MySQL
      Vite
```

## Troubleshooting

### 1. Composer gagal karena ekstensi ZIP

Periksa PHP yang sedang digunakan:

```bash
php --ini
php -m
```

Aktifkan `extension=zip` pada `php.ini` yang ditampilkan oleh `php --ini`, lalu buka terminal baru dan ulangi:

```bash
composer install
```

### 2. Koneksi database gagal

- Pastikan MySQL berjalan di Laragon.
- Pastikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` benar.
- Pastikan database sudah dibuat.
- Setelah mengubah `.env`, jalankan:

```bash
php artisan optimize:clear
```

### 3. Application key belum tersedia

```bash
php artisan key:generate
```

### 4. Asset tidak tampil

```bash
npm install
npm run build
```

Saat mengembangkan tampilan, jalankan `npm run dev` di terminal terpisah.

### 5. Route login tidak ditemukan

Periksa route dan konfigurasi panel:

```bash
php artisan route:list
php artisan route:list --path=admin
```

Pastikan konfigurasi autentikasi/login pada panel Filament dan provider panel sudah sesuai. Jangan menganggap route login tersedia sebelum memeriksa hasil `route:list`.

### 6. Error `withoutTrashed()`

Jika muncul error `Call to undefined method Illuminate\Database\Eloquent\Builder::withoutTrashed()`, telusuri pemanggilan method tersebut pada model, resource, atau query Filament. Pastikan model yang dipakai benar-benar menggunakan fitur soft delete (`SoftDeletes`) dan versi Filament/komponen yang digunakan mendukung pemanggilan tersebut. Jangan menambahkan trait secara membabi buta tanpa memeriksa migration dan kebutuhan penghapusan data.

## Pengembangan selanjutnya

- Pastikan seluruh proses transaksi memakai database transaction agar perubahan data konsisten.
- Validasi agar satu kendaraan tidak mempunyai lebih dari satu transaksi parkir aktif.
- Pastikan kapasitas area tidak terlampaui.
- Definisikan aturan pembulatan durasi dan tarif secara eksplisit.
- Terapkan policy/otorisasi untuk membatasi akses berdasarkan peran.
- Tambahkan pengujian untuk kendaraan masuk, kendaraan keluar, perhitungan biaya, dan kapasitas.
- Pastikan log aktivitas mencatat tindakan penting tanpa menyimpan informasi rahasia.
- Dokumentasikan akun demo hanya jika seeder resmi memang menyediakannya.

---

**Repository:** https://github.com/tegaradisaputra/RS_sistem_parkir  
**Branch yang ditinjau:** `main`
#   s i s t e m - p a r k i r - t e g a r - u k k  
 