<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            // Menambahkan kolom bukti_pembayaran
            $table->string('bukti_pembayaran')->nullable()->after('total_biaya');
        });

        // Mengubah default status menjadi 'pending' tanpa doctrine/dbal:
        // `->change()` butuh doctrine/dbal, jadi pakai pernyataan ALTER
        // MySQL langsung. Kolom status dibuat dengan default 'pending'
        // (lihat migrasi create pesanan), jadi ini menegaskan kembali
        // definisi yang sama.
        if (DB::getDriverName() === 'mysql') {

            DB::statement("ALTER TABLE `pesanan` MODIFY `status` VARCHAR(255) NOT NULL DEFAULT 'pending'");

        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            // Menghapus kolom bukti_pembayaran
            $table->dropColumn('bukti_pembayaran');
        });

        // Mengembalikan kolom status ke pengaturan sebelumnya
        // (default 'pending', sesuai migrasi create pesanan).
        if (DB::getDriverName() === 'mysql') {

            DB::statement("ALTER TABLE `pesanan` MODIFY `status` VARCHAR(255) NOT NULL DEFAULT 'pending'");

        }
    }
};
