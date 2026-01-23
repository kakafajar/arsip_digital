<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    use HasFactory;

    protected $table = 'surat_masuk';

    protected $fillable = [
        'nomor_surat',
        'tanggal_terima',
        'perihal',
        'asal_surat',
        'pengirim',
        'tujuan',
        'sifat',
        'jenis',
        'file_path',
        'keterangan',
        'user_id',
        'status_disposisi',
        'is_printed',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function disposisi()
    {
        // Assuming one disposition per letter for simplicity, or many?
        // Requirement says "Disposition only for Surat Masuk".
        // Usually, a letter can be disposed multiple times or to multiple people.
        // But the table structure I made links Disposisi -> SuratMasuk.
        return $this->hasMany(Disposisi::class);
    }
}
