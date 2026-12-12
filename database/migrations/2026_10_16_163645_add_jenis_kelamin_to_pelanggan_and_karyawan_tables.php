
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['L', 'P']);
        });

        Schema::table('karyawan', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->dropColumn('jenis_kelamin');
        });

        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropColumn(['jenis_kelamin', 'alamat']);
        });
    }
};
