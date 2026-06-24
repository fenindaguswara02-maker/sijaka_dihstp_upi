<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Method index untuk redirect berdasarkan role
    public function index()
    {
        $user = Auth::user();
        
        // Redirect based on role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'pegawai') {
            return redirect()->route('pegawai.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }

    // User Dashboard
    public function userDashboard()
    {
        $user = Auth::user();
        return view('user.dashboard', compact('user'));
    }

    // Pegawai Dashboard
    public function pegawaiDashboard()
    {
        $user = Auth::user();
        return view('pegawai.dashboard', compact('user'));
    }
}