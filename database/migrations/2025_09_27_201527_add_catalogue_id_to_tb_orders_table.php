<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tb_orders', function (Blueprint $table) {
            // Tambah hanya jika belum ada
            if (! Schema::hasColumn('tb_orders', 'catalogue_id')) {
                $table->unsignedBigInteger('catalogue_id')->after('id');

                // (opsional) relasi FK ke tb_catalogoue.id
                // Sesuaikan nama tabel katalog Anda (di kasus Anda: tb_catalogoue)
                // $table->foreign('catalogue_id')->references('id')->on('tb_catalogoue')->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tb_orders', function (Blueprint $table) {
            if (Schema::hasColumn('tb_orders', 'catalogue_id')) {
                // kalau tadi menambah FK, drop FK dulu
                // $table->dropForeign(['catalogue_id']);
                $table->dropColumn('catalogue_id');
            }
        });
    }
};
