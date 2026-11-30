<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $obats = Obat::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);
                $query->where(function ($query) use ($search) {
                    $query->where('nama_obat', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('satuan', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('kategori'), fn ($query) => $query->where('kategori', $request->kategori))
            ->when($request->filled('satuan'), fn ($query) => $query->where('satuan', $request->satuan))
            ->when($request->status_stok === 'habis', fn ($query) => $query->where('stok', 0))
            ->when($request->status_stok === 'menipis', fn ($query) => $query->whereBetween('stok', [1, 5]))
            ->when($request->status_stok === 'tersedia', fn ($query) => $query->where('stok', '>', 5))
            ->latest()
            ->get();

        $kategoriList = Obat::whereNotNull('kategori')->where('kategori', '!=', '')
            ->distinct()->orderBy('kategori')->pluck('kategori');
        $satuanList = Obat::whereNotNull('satuan')->where('satuan', '!=', '')
            ->distinct()->orderBy('satuan')->pluck('satuan');

        return view('obats.index', compact('obats', 'kategoriList', 'satuanList'));
    }

    public function create()
    {
        return view('obats.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        Obat::create($validated);

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('obats.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        $obat->update($validated);

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }
}