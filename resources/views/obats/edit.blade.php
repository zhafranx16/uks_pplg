@extends('layouts.app')
@section('title', 'Edit Obat - UKS')
@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-xl font-bold mb-4">Edit Obat</h1>
    <form action="{{ route('obats.update', $obat) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <label class="block text-sm">Nama Obat
            <input name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" required class="mt-1 w-full border rounded p-2">
        </label>
        <label class="block text-sm">Kategori
            <input name="kategori" value="{{ old('kategori', $obat->kategori) }}" class="mt-1 w-full border rounded p-2">
        </label>
        <label class="block text-sm">Satuan
            <input name="satuan" value="{{ old('satuan', $obat->satuan) }}" required class="mt-1 w-full border rounded p-2">
        </label>
        <label class="block text-sm">Stok
            <input type="number" min="0" name="stok" value="{{ old('stok', $obat->stok) }}" required class="mt-1 w-full border rounded p-2">
        </label>
        <label class="block text-sm">Tanggal Kadaluarsa
            <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', optional($obat->tanggal_kadaluarsa)->format('Y-m-d')) }}" required class="mt-1 w-full border rounded p-2">
        </label>
        <div class="flex justify-end gap-2">
            <a href="{{ route('obats.index') }}" class="border px-4 py-2 rounded">Batal</a>
            <button class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-900">Perbarui</button>
        </div>
    </form>
</div>
@endsection
