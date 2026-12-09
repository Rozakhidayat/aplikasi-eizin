<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('izin_keluars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('guru_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('scanned_out_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('scanned_in_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->text('alasan');
            $table->unsignedInteger('durasi_izin')->nullable();
            $table->string('qr_token', 64)->nullable()->unique();
            $table->text('catatan_guru')->nullable();
            $table->string('status')->default('Pending');
            $table->timestamp('approved_at')->nullable();

            // Waktu siswa keluar
            $table->timestamp('waktu_keluar')->nullable();

            // Batas waktu siswa harus kembali
            $table->timestamp('batas_kembali')->nullable();

            // Waktu siswa kembali
            $table->timestamp('waktu_kembali')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('izin_keluars');
    }
};
