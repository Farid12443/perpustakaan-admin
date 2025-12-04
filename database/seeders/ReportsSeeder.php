<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tb_reports')->insert([
            [
                'id_anggota' => 2914440384,
                'nama_anggota' => 'Satria Ganteng',
                'tanggal_pinjam' => now(),
                'tanggal_kembali' => null,
                'total_pinjam' => 1,
                'denda' => null,
                'status' => 'Dikembalikan'
            ]
        ]);
    }
}
