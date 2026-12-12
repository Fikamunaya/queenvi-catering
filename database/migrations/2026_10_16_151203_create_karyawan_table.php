
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('jabatan_id')
                  ->constrained('jabatan')
                  ->restrictOnDelete();

            $table->string('foto_profil')->nullable();
            $table->string('no_rekening', 50);
            $table->decimal('gaji_pokok', 12, 2)->default(0);
            $table->date('tanggal_masuk');
            $table->string('status_kerja')->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};
