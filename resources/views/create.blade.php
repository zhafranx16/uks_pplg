@extends('layouts.app')

@section('title', 'Tambah Obat - Sistem Informasi UKS')

@section('content')
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow p-6">
        <h1 class="text-xl font-bold text-slate-800 mb-4">Tambah Data Obat</h1>

        <form action="{{ route('obats.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="kode_obat" class="block text-sm font-medium text-slate-700 mb-1">Kode Obat</label>
                <input type="text" id="kode_obat" name="kode_obat" value="{{ old('kode_obat') }}" placeholder="Contoh: OBT-001" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="nama_obat" class="block text-sm font-medium text-slate-700 mb-1">Nama Obat</label>
                <input type="text" id="nama_obat" name="nama_obat" value="{{ old('nama_obat') }}" placeholder="Contoh: Paracetamol 500mg" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="satuan" class="block text-sm font-medium text-slate-700 mb-1">Satuan</label>
                <input type="text" id="satuan" name="satuan" value="{{ old('satuan') }}" placeholder="Contoh: Tablet, Strip, Botol" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="stok" class="block text-sm font-medium text-slate-700 mb-1">Stok Awal</label>
                <input type="number" id="stok" name="stok" value="{{ old('stok', 0) }}" min="0" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-1">Keterangan (Opsional)</label>
                <textarea id="keterangan" name="keterangan" rows="2"
                          class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <a href="{{ route('obats.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection