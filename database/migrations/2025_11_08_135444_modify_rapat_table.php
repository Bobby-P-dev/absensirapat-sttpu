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
        Schema::table('rapat', function (Blueprint $table) {
            $table->renameColumn('nama_rapat', 'nama_acara');
            $table->renameColumn('ruang_rapat', 'ruang_acara');
            $table->renameColumn('waktu_rapat', 'waktu_acara');
        });

        Schema::rename('rapat', 'acara');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('acara', function (Blueprint $table) {
            //
        });
    }
};
