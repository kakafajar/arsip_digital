<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    use HasFactory;

    protected $table = 'surat_keluar';

    protected $fillable = [
        'nomor_surat',
        'tanggal_surat',
        'perihal',
        'tujuan_surat',
        'penerima',
        'unit_id',
        'penandatangan',
        'file_path',
        'status',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
