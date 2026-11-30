@extends('layouts.app')

@section('title', 'Edit Kunjungan UKS - Sistem Informasi UKS')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-6">
        <h1 class="text-xl font-bold text-slate-800 mb-4">Edit Kunjungan UKS</h1>

        <form action="{{ route('kunjungans.update', $kunjungan) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="siswa_id" class="block text-sm font-medium text-slate-700 mb-1">Siswa</label>
                <select id="siswa_id" name="siswa_id" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswas as $siswa)
                        <option value="{{ $siswa->id }}" {{ old('siswa_id', $kunjungan->siswa_id) == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nama }} ({{ $siswa->kelas }} — {{ $siswa->jurusan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tanggal_kunjungan" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Kunjungan</label>
                <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan"
                       value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan) }}" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="keluhan" class="block text-sm font-medium text-slate-700 mb-1">Keluhan</label>
                <textarea id="keluhan" name="keluhan" rows="2" required
                          class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('keluhan', $kunjungan->keluhan) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="obat_id" class="block text-sm font-medium text-slate-700 mb-1">Obat Diberikan (Opsional)</label>
                    <select id="obat_id" name="obat_id"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- Tanpa Obat --</option>
                        @foreach ($obats as $obat)
                            <option value="{{ $obat->id }}" {{ old('obat_id', $kunjungan->obat_id) == $obat->id ? 'selected' : '' }}>
                                {{ $obat->nama_obat }} (Stok: {{ $obat->stok }} {{ $obat->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jumlah_obat" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Obat</label>
                    <input type="number" id="jumlah_obat" name="jumlah_obat" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}" min="0"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <a href="{{ route('kunjungans.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                    Perbarui
                </button>
            </div>
        </form>
    </div>
@endsection