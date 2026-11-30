<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($query) use ($search) {
                    $query->where('keluhan', 'like', "%{$search}%")
                        ->orWhere('tanggal_kunjungan', 'like', "%{$search}%")
                        ->orWhereHas('siswa', function ($query) use ($search) {
                            $query->where('nama', 'like', "%{$search}%")
                                ->orWhere('kelas', 'like', "%{$search}%")
                                ->orWhere('jurusan', 'like', "%{$search}%")
                                ->orWhere('no_hp', 'like', "%{$search}%");
                        })
                        ->orWhereHas('obat', function ($query) use ($search) {
                            $query->where('nama_obat', 'like', "%{$search}%")
                                ->orWhere('kategori', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('tanggal_kunjungan')
            ->get();

        return view('kunjungans.index', compact('kunjungans'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $obats = Obat::where('stok', '>', 0)->orderBy('nama_obat')->get();

        return view('kunjungans.create', compact('siswas', 'obats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'nullable|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'jumlah_obat' => 'nullable|integer|min:0',
        ]);

        $jumlahObat = $validated['jumlah_obat'] ?? 0;

        if (!empty($validated['obat_id']) && $jumlahObat > 0) {
            $obat = Obat::findOrFail($validated['obat_id']);

            if ($obat->stok < $jumlahObat) {
                return back()->withInput()->withErrors([
                    'jumlah_obat' => 'Stok obat tidak mencukupi (tersedia: ' . $obat->stok . ').',
                ]);
            }

            DB::transaction(function () use ($validated, $obat, $jumlahObat) {
                $obat->decrement('stok', $jumlahObat);

                Kunjungan::create([
                    'siswa_id' => $validated['siswa_id'],
                    'obat_id' => $obat->id,
                    'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                    'keluhan' => $validated['keluhan'],
                    'jumlah_obat' => $jumlahObat,
                ]);
            });
        } else {
            Kunjungan::create([
                'siswa_id' => $validated['siswa_id'],
                'obat_id' => null,
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'keluhan' => $validated['keluhan'],
            ]);
        }

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan UKS berhasil disimpan.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswas = Siswa::orderBy('nama')->get();
        $obats = Obat::orderBy('nama_obat')->get();

        return view('kunjungans.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'nullable|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'jumlah_obat' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $validated, $kunjungan) {
            if (!empty($kunjungan->obat_id) && $kunjungan->jumlah_obat > 0) {
                Obat::where('id', $kunjungan->obat_id)
                    ->increment('stok', $kunjungan->jumlah_obat);
            }

            $jumlahBaru = !empty($validated['obat_id']) ? ($validated['jumlah_obat'] ?? 0) : 0;

            if (!empty($validated['obat_id']) && $jumlahBaru > 0) {
                $obatBaru = Obat::findOrFail($validated['obat_id']);

                if ($obatBaru->stok < $jumlahBaru) {
                    abort(422, 'Stok obat tidak mencukupi.');
                }

                $obatBaru->decrement('stok', $jumlahBaru);
            }

            $kunjungan->update([
                'siswa_id' => $validated['siswa_id'],
                'obat_id' => !empty($validated['obat_id']) ? $validated['obat_id'] : null,
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'keluhan' => $validated['keluhan'],
                'jumlah_obat' => $jumlahBaru,
            ]);
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan UKS berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            if (!empty($kunjungan->obat_id) && $kunjungan->jumlah_obat > 0) {
                Obat::where('id', $kunjungan->obat_id)
                    ->increment('stok', $kunjungan->jumlah_obat);
            }

            $kunjungan->delete();
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan UKS berhasil dihapus.');
    }
}