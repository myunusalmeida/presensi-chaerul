<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajaran';

    protected $fillable = [
        'tahun_ajaran',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    // Label ringkas untuk dropdown: "2024-2025 - Ganjil (15 Jul 2024 s/d 20 Des 2024)"
    public function getLabelAttribute(): string
    {
        $mulai    = $this->tanggal_mulai   ? $this->tanggal_mulai->translatedFormat('d M Y')   : '-';
        $selesai  = $this->tanggal_selesai ? $this->tanggal_selesai->translatedFormat('d M Y') : '-';
        return "{$this->tahun_ajaran} — Semester {$this->semester} ({$mulai} s/d {$selesai})";
    }
}
