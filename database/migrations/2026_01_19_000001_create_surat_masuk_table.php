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
        Schema::create('surat_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat');
            $table->date('tanggal_terima');
            $table->string('perihal');
            $table->string('asal_surat');
            $table->string('pengirim');
            $table->string('tujuan');
            $table->enum('sifat', ['biasa', 'penting', 'rahasia'])->default('biasa');
            $table->enum('jenis', ['internal', 'eksternal'])->default('eksternal');
            $table->string('file_path')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->constrained('users'); // Uploader
            $table->boolean('status_disposisi')->default(false); // Has been disposed?
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_masuk');
    }
};
