<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Jalankan setiap hari jam 10:00 — kirim WA ke orang tua siswa yang hadir
Schedule::command('absensi:kirim-wa-hadir')->dailyAt('10:00');

// Jalankan setiap hari jam 16:00 — mengisi Alfa otomatis untuk siswa yang belum absen
Schedule::command('absensi:isi-alpha')->dailyAt('16:00');

// Reset database demo setiap hari jam 02:00 dini hari (ubah jam sesuai kebutuhan)
Schedule::command('demo:reset')->dailyAt('02:00');
