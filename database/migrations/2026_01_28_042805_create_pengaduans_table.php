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
        Schema::create('pengaduans', function (Blueprint $table) {
    $table->id('id_pengaduan');
    $table->foreignId('id_siswa')->constrained('siswas','id_siswa')->cascadeOnDelete();
    $table->foreignId('id_admin')->nullable()->constrained('admins','id_admin');
    $table->string('judul_pengaduan');
    $table->text('deskripsi');
    $table->string('foto')->nullable();
    $table->date('tanggal_pengaduan');
    $table->string('status')->default('Menunggu');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
