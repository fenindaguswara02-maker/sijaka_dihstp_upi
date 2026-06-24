<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanRuangan;
use App\Models\PenyewaanVidotron;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Data untuk Peminjaman Ruangan
        $activeBookings = PeminjamanRuangan::where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->count();

        $pendingBookings = PeminjamanRuangan::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->count();

        $totalBookings = PeminjamanRuangan::where('user_id', $user->id)
            ->count();

        // Data untuk Penyewaan Vidotron
        $pendingVidotron = PenyewaanVidotron::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->count();

        // Ambil data recent activities sesuai dengan yang diharapkan view
        // View menggunakan $recentActivities, bukan $allActivities
        $recentActivities = PeminjamanRuangan::with('ruangan')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'activeBookings',
            'pendingBookings',
            'totalBookings',
            'pendingVidotron',
            'recentActivities' // FIX: ganti dari $allActivities ke $recentActivities
        ));
    }
}