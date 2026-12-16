<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->string('jenjang', 20)->nullable()->after('nama');

            $table->renameColumn('akreditas', 'akreditasi');
        });

        Schema::table('jurusans', function (Blueprint $table) {
            $table->string('akreditasi', 20)->nullable()->change();

            $table->text('keterangan')->nullable()->after('akreditasi');
        });
    }

    public function down(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->dropColumn(['jenjang', 'keterangan']);
        });

        Schema::table('jurusans', function (Blueprint $table) {
            $table->renameColumn('akreditasi', 'akreditas');
        });

        Schema::table('jurusans', function (Blueprint $table) {
            $table->string('akreditas', 2)->nullable()->change();
        });
    }
};
