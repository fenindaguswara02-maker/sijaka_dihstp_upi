<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanRuangan extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_ruangan';

    protected $fillable = [
        'user_id',
        'jenis_pengaju',
        'nama_pengaju',
        'nim_nip',
        'fakultas',
        'prodi',
        'email',
        'no_telepon',
        'ruangan_id',
        'acara',
        'hari',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'jumlah_peserta',
        'keterangan',
        'lampiran_surat',
        'status',
        'alasan_penolakan'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_mulai' => 'datetime',
        'jam_selesai' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeHariIni($query)
    {
        return $query->where('tanggal', today());
    }

    public function getStatusRealTimeAttribute()
    {
        $now = now();
        $tanggalSekarang = $now->toDateString();
        $waktuSekarang = $now->toTimeString();

        if ($this->status === 'dibatalkan') {
            return 'dibatalkan';
        }

        if ($this->status !== 'disetujui') {
            return $this->status;
        }

        if ($this->tanggal->format('Y-m-d') > $tanggalSekarang) {
            return 'akan_datang';
        } elseif ($this->tanggal->format('Y-m-d') < $tanggalSekarang) {
            return 'selesai';
        } else {
            if ($waktuSekarang < $this->jam_mulai) {
                return 'akan_datang';
            } elseif ($waktuSekarang > $this->jam_selesai) {
                return 'selesai';
            } else {
                return 'berlangsung';
            }
        }
    }

    // Scope untuk peminjaman mendatang
    public function scopeMendatang($query)
    {
        return $query->where('tanggal', '>=', now()->format('Y-m-d'))
                    ->whereIn('status', ['menunggu', 'disetujui'])
                    ->orderBy('tanggal', 'asc')
                    ->orderBy('jam_mulai', 'asc');
    }

    // Accessor untuk jam mulai format pendek
    public function getJamMulaiShortAttribute()
    {
        return substr($this->jam_mulai, 0, 5);
    }

    // Accessor untuk jam selesai format pendek
    public function getJamSelesaiShortAttribute()
    {
        return substr($this->jam_selesai, 0, 5);
    }

    // Scope untuk peminjaman berdasarkan bulan
    public function scopeBulanIni($query)
    {
        return $query->whereYear('tanggal', now()->year)
                    ->whereMonth('tanggal', now()->month);
    }

    // Scope untuk peminjaman yang disetujui
    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    // Scope untuk peminjaman yang menunggu
    public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu');
    }

    // Scope untuk peminjaman yang ditolak
    public function scopeDitolak($query)
    {
        return $query->where('status', 'ditolak');
    }

    // Accessor untuk format tanggal lengkap
    public function getTanggalLengkapAttribute()
    {
        return $this->tanggal->translatedFormat('l, d F Y');
    }

    // Accessor untuk rentang waktu
    public function getRentangWaktuAttribute()
    {
        return substr($this->jam_mulai, 0, 5) . ' - ' . substr($this->jam_selesai, 0, 5);
    }

    // Cek apakah peminjaman sedang berlangsung
    public function getSedangBerlangsungAttribute()
    {
        $now = now();
        return $this->status === 'disetujui' &&
               $this->tanggal->format('Y-m-d') === $now->format('Y-m-d') &&
               $now->between(
                   \Carbon\Carbon::parse($this->jam_mulai),
                   \Carbon\Carbon::parse($this->jam_selesai)
               );
    }

    // Accessor untuk informasi pengaju lengkap
    public function getInformasiPengajuAttribute()
    {
        $info = [];
        
        if ($this->nama_pengaju) {
            $info[] = $this->nama_pengaju;
        }
        
        if ($this->jenis_pengaju) {
            $info[] = $this->jenis_pengaju;
        }
        
        if ($this->nim_nip) {
            $info[] = $this->nim_nip;
        }
        
        if ($this->fakultas && $this->prodi) {
            $info[] = $this->fakultas . ' - ' . $this->prodi;
        } elseif ($this->fakultas) {
            $info[] = $this->fakultas;
        } elseif ($this->prodi) {
            $info[] = $this->prodi;
        }
        
        return implode(' | ', $info);
    }
}