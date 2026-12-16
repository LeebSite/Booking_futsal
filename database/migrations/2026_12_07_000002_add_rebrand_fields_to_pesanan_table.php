<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rebrand Malay Sport Centre: kode booking (MSC-YYYYMMDD-NN),
     * pilihan pembayaran DP 50% / lunas + metode (QRIS / transfer),
     * status pembayaran, dan penanda jadwal member rutin.
     */
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('kode_booking', 20)->unique()->nullable()->after('id');
            $table->string('jenis_pembayaran', 10)->nullable()->after('total_biaya');
            $table->string('metode_pembayaran', 20)->nullable()->after('jenis_pembayaran');
            $table->integer('jumlah_dp')->nullable()->after('metode_pembayaran');
            $table->integer('sisa_bayar')->nullable()->after('jumlah_dp');
            $table->string('status_pembayaran', 30)->nullable()->after('sisa_bayar');
            $table->boolean('is_member_rutin')->default(false)->after('status_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn([
                'kode_booking',
                'jenis_pembayaran',
                'metode_pembayaran',
                'jumlah_dp',
                'sisa_bayar',
                'status_pembayaran',
                'is_member_rutin',
            ]);
        });
    }
};
