<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nasabahs', function (Blueprint $table) {
            $table->id();

            // Identitas SBG & nasabah
            $table->string('no_sbg', 30)->unique();      // No Surat Bukti Gadai (unik)
            $table->string('nama', 150);
            $table->string('email', 150)->nullable();
            $table->string('no_wa', 30)->nullable();

            // Tanggal penting (gunakan datetime untuk presisi jam)
            $table->dateTime('tanggal_kredit');
            $table->dateTime('tanggal_jatuh_tempo');

            // Jadwal & status pengingat
            $table->dateTime('reminder_at')->nullable()->index();     // = jatuh_tempo - 72 jam
            $table->timestamp('reminder_sent_at')->nullable()->index();

            $table->timestamps();

            // Index tambahan untuk query yang sering dipakai
            $table->index(['tanggal_jatuh_tempo']);
            $table->index(['email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nasabahs');
    }
};
