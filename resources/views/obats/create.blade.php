@extends('layouts.app')
@section('title', 'Tambah Obat - UKS')
@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-xl font-bold mb-4">Tambah Obat</h1>
    <form action="{{ route('obats.store') }}" method="POST" class="space-y-4">
        @csrf
        <label class="block text-sm">Nama Obat
            <input name="nama_obat" value="{{ old('nama_obat') }}" required class="mt-1 w-full border rounded p-2">
        </label>
        <label class="block text-sm">Kategori
            <input name="kategori" value="{{ old('kategori') }}" class="mt-1 w-full border rounded p-2">
        </label>
        <label class="block text-sm">Satuan
            <input name="satuan" value="{{ old('satuan') }}" required class="mt-1 w-full border rounded p-2">
        </label>
        <label class="block text-sm">Stok
            <input type="number" min="0" name="stok" value="{{ old('stok', 0) }}" required class="mt-1 w-full border rounded p-2">
        </label>
        <label class="block text-sm">Tanggal Kadaluarsa
            <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}" required class="mt-1 w-full border rounded p-2">
        </label>
        <div class="flex justify-end gap-2">
            <a href="{{ route('obats.index') }}" class="border px-4 py-2 rounded">Batal</a>
            <button class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-900">Simpan</button>
        </div>
    </form>
</div>
@endsection
