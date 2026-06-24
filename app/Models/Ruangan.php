<?php
// app/Models/Ruangan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    use HasFactory;

    protected $table = 'ruangan'; 

    protected $fillable = [
        'kode_ruangan',
        'nama_ruangan',
        'kapasitas',
        'fasilitas',
        'status',
        'lokasi',
        'keterangan',
        'foto'
    ];

    // Relasi ke jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }
    
    // Method untuk cek ketersediaan ruangan
    public function isAvailable($tanggal, $jam_mulai, $jam_selesai, $excludeJadwalId = null)
    {
        // Cek status ruangan
        if ($this->status !== 'tersedia') {
            return false;
        }
        
        // Cek konflik dengan jadwal kantor
        $queryJadwal = Jadwal::where('ruangan_id', $this->id)
            ->where('tanggal', $tanggal)
            ->where(function($q) use ($jam_mulai, $jam_selesai) {
                $q->where(function($q2) use ($jam_mulai, $jam_selesai) {
                    $q2->where('waktu_mulai', '<', $jam_selesai)
                       ->where('waktu_selesai', '>', $jam_mulai);
                });
            });
        
        if ($excludeJadwalId) {
            $queryJadwal->where('id', '!=', $excludeJadwalId);
        }
        
        $konflikJadwal = $queryJadwal->exists();
        
        // Cek konflik dengan peminjaman ruangan (jika ada)
        $konflikPeminjaman = false;
        if (class_exists('App\Models\PeminjamanRuangan')) {
            $queryPeminjaman = \App\Models\PeminjamanRuangan::where('ruangan_id', $this->id)
                ->where('tanggal', $tanggal)
                ->where('status', 'disetujui')
                ->where(function($q) use ($jam_mulai, $jam_selesai) {
                    $q->where(function($q2) use ($jam_mulai, $jam_selesai) {
                        $q2->where('jam_mulai', '<', $jam_selesai)
                           ->where('jam_selesai', '>', $jam_mulai);
                    });
                });
            
            $konflikPeminjaman = $queryPeminjaman->exists();
        }
        
        return !$konflikJadwal && !$konflikPeminjaman;
    }
}