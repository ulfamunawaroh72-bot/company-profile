# Sriwijaya Digital CMS

Aplikasi **Full-Stack Web Company Profile dan Content Management System (CMS)** berbasis Laravel yang dikembangkan sebagai proyek praktikum mata kuliah Rekayasa Web di Politeknik Negeri Sriwijaya.

Aplikasi ini menyediakan halaman publik untuk menampilkan informasi perusahaan serta halaman administrator untuk mengelola konten website.

---

## Fitur Utama Sistem

### 1. Frontend Publik

- Halaman utama Company Profile.
- Tampilan informasi perusahaan.
- Halaman katalog layanan.
- Halaman portofolio proyek.
- Pencarian dan filter portofolio.
- Halaman detail portofolio.
- Formulir kontak untuk pengunjung.
- Tampilan responsif.

### 2. Autentikasi Administrator

- Login administrator.
- Proteksi halaman administrator menggunakan middleware.
- Pengelolaan sesi autentikasi.
- Logout administrator.

### 3. Back-Office CMS

- Dashboard administrator.
- Manajemen kategori.
- Manajemen layanan (Services CRUD).
- Manajemen portofolio (Portfolios CRUD).
- Pengelolaan pesan masuk (Inquiries).
- Pengaturan informasi perusahaan.

### 4. Keamanan Sistem

- Password menggunakan hashing.
- Validasi input.
- Perlindungan CSRF.
- Proteksi akses halaman administrator.
- Pencegahan Stored XSS melalui Blade escaping.

---

## Teknologi yang Digunakan

- PHP
- Laravel
- MySQL
- Blade Template
- Tailwind CSS
- JavaScript
- Alpine.js
- Git dan GitHub

---

## Panduan Instalasi dan Setup Lokal

### 1. Clone Repository

```bash
git clone [URL_REPOSITORY]
cd company-profile
```

### 2. Install Dependensi

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file konfigurasi:

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buat database MySQL melalui phpMyAdmin.

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=[NAMA_DATABASE]
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi Database

```bash
php artisan migrate --seed
```

### 6. Hubungkan Storage

```bash
php artisan storage:link
```

### 7. Build Asset

```bash
npm run build
```

### 8. Jalankan Server

```bash
php artisan serve
```

Akses aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

---

## Struktur Pengguna

**Administrator**

Administrator memiliki akses untuk mengelola data dan konten website melalui halaman dashboard CMS.

**Pengunjung**

Pengunjung dapat melihat informasi perusahaan, layanan, portofolio, dan mengirim pesan melalui formulir kontak.

---

## Pengembang

Dikembangkan oleh:

**Dinda Zuyyin**  
Program Studi D3 Manajemen Informatika  
Politeknik Negeri Sriwijaya

---

## Lisensi

Proyek ini dikembangkan untuk keperluan pembelajaran Praktikum Rekayasa Web.
