<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->string('no_referensi')->unique()->nullable()->after('id');
            $table->string('kota')->nullable();
            $table->date('tanggal_surat')->nullable();
            $table->string('perihal')->nullable();
            $table->string('perusahaan_tujuan')->nullable();
            $table->string('cp')->nullable();
            $table->string('pengirim')->nullable();
            $table->string('penandatangan_perusahaan')->nullable();
            $table->string('penandatangan_nama')->nullable();
        });

        Schema::create('penawaran_jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penawaran_id')->constrained('quotations')->onDelete('cascade');
            $table->date('tanggal');
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penawaran_jadwal');
        Schema::table('quotations', function (Blueprint $table) {
            $table->dropColumn([
                'no_referensi', 'kota', 'tanggal_surat', 'perihal',
                'perusahaan_tujuan', 'cp', 'pengirim',
                'penandatangan_perusahaan', 'penandatangan_nama',
            ]);
        });
    }
};
