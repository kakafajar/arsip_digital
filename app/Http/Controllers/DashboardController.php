<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\Disposisi; // For future usage if needed in dashboard stats from scratch

class DashboardController extends Controller
{
    public function index()
    {
        // Simple placeholders for stats
        $totalSuratMasuk = SuratMasuk::count();
        $totalSuratKeluar = SuratKeluar::count();
        $totalArsip = $totalSuratMasuk + $totalSuratKeluar; // Simplification for now

        $latestSuratMasuk = SuratMasuk::latest()->take(5)->get();

        return view('dashboard', compact('totalSuratMasuk', 'totalSuratKeluar', 'totalArsip', 'latestSuratMasuk'));
    }
}
