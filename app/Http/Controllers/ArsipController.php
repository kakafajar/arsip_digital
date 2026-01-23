<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->kategori ?? 'masuk'; // default to surat masuk
        
        if ($kategori == 'keluar') {
            $arsip = \App\Models\SuratKeluar::latest()->get(); // Assume all Surat Keluar are archives
        } else {
            $arsip = SuratMasuk::where('is_printed', true)->latest()->get();
        }

        return view('arsip.index', compact('arsip', 'kategori'));
    }
}
