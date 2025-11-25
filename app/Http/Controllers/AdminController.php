<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tugas;
use App\Models\Ruang;
use App\Models\Jadwal;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers  = User::count();
        $totalTugas  = Tugas::count();
        $totalRuang  = Ruang::count();
        $totalJadwal = Jadwal::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalTugas',
            'totalRuang',
            'totalJadwal',
        ));
    }
}
