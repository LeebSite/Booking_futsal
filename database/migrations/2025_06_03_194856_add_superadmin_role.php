<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;  // Tambahkan ini

class AddSuperadminRole extends Migration
{
    public function up()
    {
        Schema::table('pengguna', function (Blueprint $table) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE pengguna MODIFY role ENUM('superadmin', 'admin', 'customer') NOT NULL DEFAULT 'customer'");
            } else {
                $table->string('role')->default('customer')->change();
            }
        });
    }

    public function down()
    {
        Schema::table('pengguna', function (Blueprint $table) {
            if (DB::getDriverName() === 'mysql') {

                DB::statement("ALTER TABLE pengguna MODIFY role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer'");

            }
        });
    }
}