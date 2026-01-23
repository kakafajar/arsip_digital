<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surat_keluar', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->date('tanggal_surat');
            $table->string('perihal');
            $table->string('tujuan_surat'); // Kepada Yth...
            $table->string('penerima'); // Instansi/Orang
            $table->foreignId('unit_id')->constrained('units'); // Unit Pembuat
            $table->string('penandatangan');
            $table->string('file_path')->nullable();
            $table->enum('status', ['draft', 'dikirim'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keluar');
    }
};
