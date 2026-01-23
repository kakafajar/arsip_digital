<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratKeluar;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;

class SuratKeluarController extends Controller
{
    public function index()
    {
        $suratKeluar = SuratKeluar::latest()->get();
        return view('surat_keluar.index', compact('suratKeluar'));
    }

    public function create()
    {
        $units = Unit::all();
        return view('surat_keluar.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'required|unique:surat_keluar,nomor_surat',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required',
            'tujuan_surat' => 'required',
            'penerima' => 'required',
            'unit_id' => 'required|exists:units,id',
            'penandatangan' => 'required',
        ]);

        SuratKeluar::create([
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'tujuan_surat' => $request->tujuan_surat,
            'penerima' => $request->penerima,
            'unit_id' => $request->unit_id,
            'penandatangan' => $request->penandatangan,
            // 'file_path' => $file_path, // Upload logic if needed later
            'status' => 'draft', // Default
        ]);

        return redirect()->route('surat-keluar.index')->with('success', 'Surat Keluar berhasil ditambahkan.');
    }
}
