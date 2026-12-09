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
        Schema::create('izin_masuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('alasan');
            $table->date('tanggal_izin');
            $table->string('qr_token', 64)->unique();
            $table->foreignId('scanned_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();
            $table->timestamp('scanned_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('izin_masuks');
    }
};
