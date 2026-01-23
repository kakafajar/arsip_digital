<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = SuratMasuk::latest();
        
        if ($request->has('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $suratMasuk = $query->get();
        return view('surat_masuk.index', compact('suratMasuk'));
    }

    public function create(Request $request)
    {
        $jenis = $request->jenis;
        return view('surat_masuk.create', compact('jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'required',
            'tanggal_terima' => 'required|date',
            'perihal' => 'required',
            'asal_surat' => 'required',
            // Add other validations as needed
        ]);

        SuratMasuk::create([
            'nomor_surat' => $request->nomor_surat,
            'tanggal_terima' => $request->tanggal_terima,
            'perihal' => $request->perihal,
            'asal_surat' => $request->asal_surat,
            'pengirim' => $request->pengirim ?? '-',
            'tujuan' => $request->tujuan ?? '-',
            'keterangan' => $request->keterangan,
            'jenis' => $request->jenis,
            'sifat' => $request->sifat,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('surat-masuk.index')->with('success', 'Surat Masuk berhasil ditambahkan.');
    }

    public function printDisposisi($id)
    {
        $surat = SuratMasuk::findOrFail($id);
        
        // Update status is_printed
        $surat->update(['is_printed' => true]);
        
        $units = Unit::all();

        return view('disposisi.print', compact('surat', 'units'));
    }
}
