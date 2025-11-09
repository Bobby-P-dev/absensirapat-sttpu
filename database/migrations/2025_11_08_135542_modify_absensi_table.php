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
        Schema::table('absensi', function (Blueprint $table) {
            $table->string('email')->after('divisi')->nullable();
            $table->string('nomor_telepon')->after('email')->nullable();

            $table->dropForeign(['rapat_id']);

            $table->renameColumn('rapat_id', 'acara_id');
            $table->foreign('acara_id')
                ->references('id')
                ->on('acara')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {

            $table->dropForeign(['acara_id']);
            $table->renameColumn('acara_id', 'rapat_id');

            $table->foreign('rapat_id')
                ->references('id')
                ->on('rapat')
                ->onDelete('cascade');
            $table->dropColumn(['email', 'nomor_telepon']);
        });
    }
};
