# Cara Menjalankan — Aplikasi Presensi Sekolah

## Kebutuhan Sistem

| Kebutuhan | Versi Minimum |
|---|---|
| PHP | 8.2 |
| Composer | 2.x |
| Node.js | 18.x |
| MySQL | 8.x |
| Web Server | Apache / Nginx (atau `php artisan serve`) |

---

## Langkah Instalasi

### 1. Ekstrak & Masuk ke Folder Proyek

```bash
cd presensi-sekolah
```

### 2. Install Dependency PHP

```bash
composer install
```

### 3. Install Dependency Node.js

```bash
npm install
```

### 4. Salin File Konfigurasi

```bash
cp .env.example .env
```

### 5. Generate App Key

```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Buka file `.env`, lalu ubah bagian database dari SQLite ke MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=presensi_sekolah
DB_USERNAME=root
DB_PASSWORD=
```

> Buat database `presensi_sekolah` terlebih dahulu di MySQL/phpMyAdmin sebelum lanjut.

### 7. Jalankan Migrasi & Seeder

```bash
php artisan migrate --seed
```

Perintah ini akan membuat semua tabel dan mengisi data awal (admin, pengaturan sekolah, tahun ajaran, hari libur, guru, kelas, dan siswa contoh).

### 8. Buat Symbolic Link Storage

```bash
php artisan storage:link
```

### 9. Build Asset Frontend

Untuk **pengembangan** (dengan hot reload):
```bash
npm run dev
```

Untuk **produksi**:
```bash
npm run build
```

---

## Menjalankan Aplikasi

### Mode Development (Lokal)

```bash
php artisan serve
```

Akses di browser: **http://localhost:8000**

### Mode Produksi (Apache/Nginx)

Arahkan `DocumentRoot` / `root` web server ke folder **`public/`** milik proyek.

---

## Login Default

Setelah seeder berhasil dijalankan, gunakan akun berikut:

| Role | Email | Password |
|---|---|---|
| Admin | admin@smp.sch.id | admin123 |

> **Penting:** Segera ubah password setelah pertama kali login.

---

## Konfigurasi WhatsApp (Opsional)

Fitur notifikasi WhatsApp ke orang tua menggunakan layanan [Fonnte](https://fonnte.com). Tambahkan konfigurasi berikut di file `.env`:

```env
WA_API_TOKEN=isi_token_fonnte_anda
WA_API_URL=https://api.fonnte.com/send
```

Jika tidak dikonfigurasi, fitur notifikasi WhatsApp tidak akan aktif namun aplikasi tetap berjalan normal.

---

## Fitur Alpha Otomatis (Scheduler)

Aplikasi memiliki scheduler yang berjalan setiap hari pukul **16:00** untuk mencatat siswa yang tidak hadir sebagai **Alfa** secara otomatis.

Agar scheduler berjalan, tambahkan **Cron Job** di server:

```bash
* * * * * cd /path/ke/folder/proyek && php artisan schedule:run >> /dev/null 2>&1
```

Untuk menjalankan alpha otomatis secara **manual**:

```bash
# Isi alpha untuk hari ini
php artisan absensi:isi-alpha

# Isi alpha untuk tanggal tertentu
php artisan absensi:isi-alpha --tanggal=2026-03-28
```

---

## Ringkasan Perintah

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# (edit .env → sesuaikan konfigurasi database)
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```
