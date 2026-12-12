<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        $jabatan = [
            [
                'nama_jabatan' => 'Koki',
                'deskripsi' => 'Bertugas memasak dan menyiapkan makanan.',
            ],
            [
                'nama_jabatan' => 'Staf Pengemasan',
                'deskripsi' => 'Bertugas mengemas dan menata makanan.',
            ],
            [
                'nama_jabatan' => 'Staf Pengantaran',
                'deskripsi' => 'Bertugas mengantarkan pesanan ke lokasi.',
            ],
            [
                'nama_jabatan' => 'Staf Pelayanan Acara',
                'deskripsi' => 'Bertugas menyajikan makanan dan melayani tamu saat acara.',
            ],
        ];

        foreach ($jabatan as $item) {
            DB::table('jabatan')->updateOrInsert(
                ['nama_jabatan' => $item['nama_jabatan']],
                $item
            );
        }
    }
}
