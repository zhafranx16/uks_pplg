<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $obats = [
            ['nama_obat' => 'Paracetamol', 'kategori' => 'Obat Demam', 'stok' => 50, 'satuan' => 'tablet', 'tanggal_kadaluarsa' => '2027-12-31'],
            ['nama_obat' => 'Antasida', 'kategori' => 'Obat Maag', 'stok' => 30, 'satuan' => 'tablet', 'tanggal_kadaluarsa' => '2027-10-31'],
            ['nama_obat' => 'Plester Luka', 'kategori' => 'Perlengkapan P3K', 'stok' => 100, 'satuan' => 'pcs', 'tanggal_kadaluarsa' => '2028-06-30'],
        ];

        foreach ($obats as $obat) {
            DB::table('obats')->updateOrInsert(
                ['nama_obat' => $obat['nama_obat']],
                array_merge($obat, ['updated_at' => now(), 'created_at' => now()])
            );
        }
    }
}