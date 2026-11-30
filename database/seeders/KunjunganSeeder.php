<?php

namespace Database\Seeders;

use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $ahmad = Siswa::where('nama', 'Ahmad Fauzan')->first();
        $rizky = Siswa::where('nama', 'Rizky Pratama')->first();
        $dinda = Siswa::where('nama', 'Dinda Putri')->first();

        $paracetamol = Obat::where('nama_obat', 'Paracetamol')->first();
        $antasida = Obat::where('nama_obat', 'Antasida')->first();

        $kunjungans = [
            [
                'siswa_id' => $ahmad?->id,
                'obat_id' => $paracetamol?->id,
                'tanggal_kunjungan' => '2026-11-28',
                'keluhan' => 'Demam dan badan terasa lemas',
                'jumlah_obat' => 2,
            ],
            [
                'siswa_id' => $rizky?->id,
                'obat_id' => $antasida?->id,
                'tanggal_kunjungan' => '2026-11-29',
                'keluhan' => 'Nyeri perut dan rasa mual',
                'jumlah_obat' => 1,
            ],
            [
                'siswa_id' => $dinda?->id,
                'obat_id' => null,
                'tanggal_kunjungan' => '2026-11-30',
                'keluhan' => 'Pusing akibat kurang istirahat',
                'jumlah_obat' => 0,
            ],
        ];

        foreach ($kunjungans as $kunjungan) {
            if ($kunjungan['siswa_id']) {
                DB::table('kunjungans')->updateOrInsert(
                    [
                        'siswa_id' => $kunjungan['siswa_id'],
                        'tanggal_kunjungan' => $kunjungan['tanggal_kunjungan'],
                        'keluhan' => $kunjungan['keluhan'],
                    ],
                    array_merge($kunjungan, ['updated_at' => now(), 'created_at' => now()])
                );
            }
        }
    }
}
