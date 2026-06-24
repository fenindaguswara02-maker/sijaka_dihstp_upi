<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PeminjamanRuangan;
use App\Models\PenyewaanVidotron;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Data statistik utama
            $data = [
                'totalUsers' => User::count(),
                'totalPegawai' => User::where('role', 'pegawai')->where('status', 'active')->count(),
                'totalPeminjamanRuangan' => PeminjamanRuangan::where('status', 'disetujui')->count(),
                'totalPeminjamanVidotron' => PenyewaanVidotron::where('status', 'disetujui')->count(),
            ];
            
            // DEBUG: Cek data di database
            \Log::info('=== DASHBOARD DEBUG ===');
            \Log::info('Total peminjaman ruangan: ' . PeminjamanRuangan::count());
            \Log::info('Total peminjaman ruangan disetujui: ' . PeminjamanRuangan::where('status', 'disetujui')->count());
            
            $peminjamanDisetujui = PeminjamanRuangan::where('status', 'disetujui')->get();
            \Log::info('Data peminjaman disetujui:');
            foreach ($peminjamanDisetujui as $p) {
                \Log::info('- ID: ' . $p->id . ', Tanggal: ' . $p->tanggal . ', Status: ' . $p->status);
            }
            // END DEBUG
            
            // Data untuk Jadwal yang Disetujui (SEMUA yang disetujui, tidak peduli tanggal)
            $data['jadwalDisetujui'] = PeminjamanRuangan::with(['user', 'ruangan'])
                ->where('status', 'disetujui')
                ->orderBy('tanggal', 'asc')
                ->orderBy('jam_mulai', 'asc')
                ->limit(5)
                ->get();
            
            // DEBUG data jadwal disetujui
            \Log::info('Jadwal disetujui yang akan ditampilkan: ' . $data['jadwalDisetujui']->count());
            foreach ($data['jadwalDisetujui'] as $jadwal) {
                \Log::info('Jadwal: ' . $jadwal->id . ' - ' . $jadwal->tanggal . ' - ' . ($jadwal->ruangan->nama_ruangan ?? 'No ruangan'));
            }
            
            $data['vidotronDisetujui'] = PenyewaanVidotron::with('user')
                ->where('status', 'disetujui')
                ->orderBy('tanggal_mulai', 'asc')
                ->orderBy('waktu_mulai', 'asc')
                ->limit(5)
                ->get();
            
            // Data untuk Recent Users
            $data['recentUsers'] = User::orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
                
            // Data untuk Jadwal Mendatang (hanya yang tanggalnya >= hari ini)
            $data['jadwalMendatang'] = PeminjamanRuangan::with(['user', 'ruangan'])
                ->where('status', 'disetujui')
                ->where('tanggal', '>=', Carbon::today())
                ->orderBy('tanggal', 'asc')
                ->orderBy('jam_mulai', 'asc')
                ->limit(10)
                ->get();

            return view('admin.dashboard', $data);

        } catch (\Exception $e) {
            \Log::error('Error in DashboardController: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Return default data jika error
            return view('admin.dashboard', [
                'totalUsers' => 0,
                'totalPegawai' => 0,
                'totalPeminjamanRuangan' => 0,
                'totalPeminjamanVidotron' => 0,
                'jadwalDisetujui' => collect(),
                'vidotronDisetujui' => collect(),
                'recentUsers' => collect(),
                'jadwalMendatang' => collect()
            ]);
        }
    }
}