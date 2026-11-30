<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use DatabaseTransactions;

    public function test_siswa_crud_works(): void
    {
        $user = User::factory()->create(['name' => 'Petugas UKS']);

        $this->actingAs($user)
            ->post(route('siswas.store'), [
                'nama' => 'Siswa CRUD Test',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'L',
                'no_hp' => '081200000001',
            ])
            ->assertRedirect(route('siswas.index'));

        $siswa = Siswa::where('nama', 'Siswa CRUD Test')->firstOrFail();

        $this->actingAs($user)
            ->get(route('siswas.index'))
            ->assertOk()
            ->assertSee('Siswa CRUD Test');

        $this->actingAs($user)
            ->put(route('siswas.update', $siswa), [
                'nama' => 'Siswa CRUD Updated',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'P',
                'no_hp' => '081200000002',
            ])
            ->assertRedirect(route('siswas.index'));

        $this->assertDatabaseHas('siswas', [
            'id' => $siswa->id,
            'nama' => 'Siswa CRUD Updated',
            'kelas' => 'XI PPLG 2',
        ]);

        $this->actingAs($user)
            ->delete(route('siswas.destroy', $siswa))
            ->assertRedirect(route('siswas.index'));

        $this->assertDatabaseMissing('siswas', ['id' => $siswa->id]);
    }

    public function test_obat_crud_works(): void
    {
        $user = User::factory()->create(['name' => 'Petugas UKS']);

        $this->actingAs($user)
            ->post(route('obats.store'), [
                'nama_obat' => 'Obat CRUD Test',
                'kategori' => 'Obat Tes',
                'satuan' => 'tablet',
                'stok' => 25,
                'tanggal_kadaluarsa' => '2027-12-31',
            ])
            ->assertRedirect(route('obats.index'));

        $obat = Obat::where('nama_obat', 'Obat CRUD Test')->firstOrFail();

        $this->actingAs($user)
            ->get(route('obats.index'))
            ->assertOk()
            ->assertSee('Obat CRUD Test');

        $this->actingAs($user)
            ->put(route('obats.update', $obat), [
                'nama_obat' => 'Obat CRUD Updated',
                'kategori' => 'Obat Tes Updated',
                'satuan' => 'capsule',
                'stok' => 30,
                'tanggal_kadaluarsa' => '2028-01-31',
            ])
            ->assertRedirect(route('obats.index'));

        $this->assertDatabaseHas('obats', [
            'id' => $obat->id,
            'nama_obat' => 'Obat CRUD Updated',
            'stok' => 30,
        ]);

        $this->actingAs($user)
            ->delete(route('obats.destroy', $obat))
            ->assertRedirect(route('obats.index'));

        $this->assertDatabaseMissing('obats', ['id' => $obat->id]);
    }

    public function test_kunjungan_crud_works(): void
    {
        $user = User::factory()->create(['name' => 'Petugas UKS']);

        $siswa = Siswa::create([
            'nama' => 'Siswa Kunjungan Test',
            'kelas' => 'X PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'L',
            'no_hp' => '081200000003',
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Obat Kunjungan Test',
            'kategori' => 'Obat Tes',
            'satuan' => 'tablet',
            'stok' => 10,
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        $this->actingAs($user)
            ->post(route('kunjungans.store'), [
                'siswa_id' => $siswa->id,
                'obat_id' => $obat->id,
                'tanggal_kunjungan' => '2026-11-30',
                'keluhan' => 'Keluhan CRUD Test',
                'jumlah_obat' => 2,
            ])
            ->assertRedirect(route('kunjungans.index'));

        $kunjungan = Kunjungan::where('keluhan', 'Keluhan CRUD Test')->firstOrFail();

        $this->actingAs($user)
            ->get(route('kunjungans.index'))
            ->assertOk()
            ->assertSee('Keluhan CRUD Test');

        $this->actingAs($user)
            ->put(route('kunjungans.update', $kunjungan), [
                'siswa_id' => $siswa->id,
                'obat_id' => $obat->id,
                'tanggal_kunjungan' => '2026-12-01',
                'keluhan' => 'Keluhan CRUD Updated',
                'jumlah_obat' => 1,
            ])
            ->assertRedirect(route('kunjungans.index'));

        $this->assertDatabaseHas('kunjungans', [
            'id' => $kunjungan->id,
            'keluhan' => 'Keluhan CRUD Updated',
            'tanggal_kunjungan' => '2026-12-01',
        ]);

        $this->actingAs($user)
            ->delete(route('kunjungans.destroy', $kunjungan))
            ->assertRedirect(route('kunjungans.index'));

        $this->assertDatabaseMissing('kunjungans', ['id' => $kunjungan->id]);
    }
}
