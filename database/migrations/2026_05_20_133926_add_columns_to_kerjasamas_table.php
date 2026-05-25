<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kerjasamas', function (Blueprint $table) {
            $table->string('tipe')->default('MoU')->after('id');
            $table->foreignId('parent_id')->nullable()->after('tipe')->constrained('kerjasamas')->nullOnDelete();
            $table->string('nomor_dokumen')->nullable()->after('judul_kerjasama');
            $table->string('kategori_mitra')->nullable()->after('mitra');
            $table->string('status')->default('proses')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kerjasamas', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['tipe', 'parent_id', 'nomor_dokumen', 'kategori_mitra']);
            // Revert status to enum
            $table->enum('status', ['aktif', 'berakhir', 'proses'])->change();
        });
    }
};
