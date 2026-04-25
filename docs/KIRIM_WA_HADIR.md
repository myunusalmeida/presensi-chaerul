# Notifikasi WhatsApp Harian - Siswa Hadir

Fitur ini mengirim WhatsApp ke orang tua siswa yang **hadir** pada hari tersebut secara batch (1x sehari jam 10:00), bukan realtime per siswa. Cara ini meminimalisir risiko nomor WhatsApp/Fonnte terblokir.

---

## Cara Kerja

- Setiap hari jam **10:00**, sistem otomatis mengambil semua siswa berstatus `Hadir` hari ini
- WA dikirim ke nomor `no_hp` masing-masing siswa, dengan jeda **3 detik** antar pesan
- Hari libur dan akhir pekan **dilewati otomatis**
- Jika tahun ajaran tidak aktif, proses dihentikan

### Contoh Pesan yang Dikirim

```
Yth. Bapak/Ibu orang tua Budi Santoso,

Budi Santoso telah *HADIR* di sekolah pada:
Senin, 19 April 2026

— SMA Negeri 1 Contoh
```

---

## Setup Cron di Hosting/Server

Agar Laravel Scheduler berjalan otomatis, tambahkan **1 cron entry** di server:

```bash
* * * * * cd /path/ke/project && php artisan schedule:run >> /dev/null 2>&1
```

> Ganti `/path/ke/project` dengan path absolut project di server Anda.

### Cara Menambahkan Cron

**Di cPanel Hosting:**
1. Login cPanel → **Cron Jobs**
2. Set interval: `* * * * *` (setiap menit)
3. Command: `cd /home/username/public_html && php artisan schedule:run >> /dev/null 2>&1`

**Di VPS/Linux:**
```bash
crontab -e
```
Tambahkan baris:
```
* * * * * cd /path/ke/project && php artisan schedule:run >> /dev/null 2>&1
```

---

## Menjalankan Manual (untuk testing)

```bash
# Kirim untuk hari ini
php artisan absensi:kirim-wa-hadir

# Kirim untuk tanggal tertentu
php artisan absensi:kirim-wa-hadir --tanggal=2026-04-19

# Ubah jeda antar pesan (default 3 detik)
php artisan absensi:kirim-wa-hadir --delay=5
```

---

## Jadwal yang Berjalan Otomatis

| Command | Jadwal | Fungsi |
|---------|--------|--------|
| `absensi:kirim-wa-hadir` | Setiap hari jam 10:00 | Kirim WA siswa hadir ke orang tua |
| `absensi:isi-alpha` | Setiap hari jam 16:00 | Isi Alfa otomatis siswa yang belum absen |

---

## Syarat Agar WA Terkirim

1. **Fonnte token** sudah diisi di menu **Pengaturan** (oleh Admin)
2. **Nomor HP** siswa sudah diisi di data siswa
3. Cron sudah terpasang di server
4. Nomor Fonnte tidak sedang diblokir WhatsApp
