@extends('layouts.app')
@section('title', 'Tambah Kunjungan UKS')
@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-6"><h1 class="text-xl font-bold mb-4">Tambah Kunjungan UKS</h1><form action="{{ route('kunjungans.store') }}" method="POST" class="space-y-4">@csrf
<label class="block text-sm">Siswa<select name="siswa_id" required class="mt-1 w-full border rounded p-2"><option value="">-- Pilih Siswa --</option>@foreach($siswas as $siswa)<option value="{{ $siswa->id }}" @selected(old('siswa_id')==$siswa->id)>{{ $siswa->nama }} — {{ $siswa->kelas }} — {{ $siswa->jurusan }}</option>@endforeach</select></label>
<label class="block text-sm">Tanggal<input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}" required class="mt-1 w-full border rounded p-2"></label>
<label class="block text-sm">Keluhan<textarea name="keluhan" required class="mt-1 w-full border rounded p-2">{{ old('keluhan') }}</textarea></label>
<div class="grid sm:grid-cols-2 gap-4"><label class="block text-sm">Obat<select name="obat_id" class="mt-1 w-full border rounded p-2"><option value="">-- Tanpa Obat --</option>@foreach($obats as $obat)<option value="{{ $obat->id }}" @selected(old('obat_id')==$obat->id)>{{ $obat->nama_obat }} (Stok: {{ $obat->stok }})</option>@endforeach</select></label><label class="block text-sm">Jumlah Obat<input type="number" min="0" name="jumlah_obat" value="{{ old('jumlah_obat', 0) }}" class="mt-1 w-full border rounded p-2"></label></div>
<div class="flex justify-end gap-2"><a href="{{ route('kunjungans.index') }}" class="border px-4 py-2 rounded">Batal</a><button class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-900">Simpan</button></div></form></div>@endsection
