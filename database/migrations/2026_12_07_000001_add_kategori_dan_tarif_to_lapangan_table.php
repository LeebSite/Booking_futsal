<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Malay Sport Centre punya 2 cabang olahraga (Futsal & Badminton)
     * dengan 3 tarif per jam (Siang / Malam / Dini Hari), jadi satu
     * kolom `harga_per_jam` tidak lagi cukup.
     */
    public function up(): void
    {
        Schema::table('lapangan', function (Blueprint $table) {
            $table->string('kategori', 20)->default('futsal')->after('nama_lapangan');
            $table->integer('harga_siang')->default(0)->after('harga_per_jam');
            $table->integer('harga_malam')->default(0)->after('harga_siang');
            $table->integer('harga_dinihari')->default(0)->after('harga_malam');
        });

        // Baris lama (Lapangan A–D) hanya punya satu harga: pakai harga itu
        // untuk ketiga tarif sampai admin mengubahnya.
        DB::table('lapangan')->update([
            'harga_siang' => DB::raw('harga_per_jam'),
            'harga_malam' => DB::raw('harga_per_jam'),
            'harga_dinihari' => DB::raw('harga_per_jam'),
        ]);
    }

    public function down(): void
    {
        Schema::table('lapangan', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'harga_siang', 'harga_malam', 'harga_dinihari']);
        });
    }
};
