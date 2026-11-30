@extends('layouts.app')
@section('title', 'Edit Siswa - UKS')
@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-xl font-bold mb-4">Edit Data Siswa</h1>
    <form action="{{ route('siswas.update', $siswa) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <label class="block text-sm">Nama
            <input name="nama" value="{{ old('nama', $siswa->nama) }}" required class="mt-1 w-full border rounded-lg p-2">
        </label>
        <label class="block text-sm">Kelas
            <input name="kelas" value="{{ old('kelas', $siswa->kelas) }}" required class="mt-1 w-full border rounded-lg p-2">
        </label>
        <label class="block text-sm">Jurusan
            <input name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" required class="mt-1 w-full border rounded-lg p-2">
        </label>
        <label class="block text-sm">Jenis Kelamin
            <select name="jenis_kelamin" required class="mt-1 w-full border rounded-lg p-2">
                <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin)==='L' || old('jenis_kelamin', $siswa->jenis_kelamin)==='Laki-laki')>Laki-laki
                </option>
                <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin)==='P' || old('jenis_kelamin', $siswa->jenis_kelamin)==='Perempuan')>Perempuan
                </option>
            </select>
        </label>
        <label class="block text-sm">No. HP
            <input name="no_hp" type="tel" inputmode="numeric" pattern="[0-9]{10,20}" maxlength="20" value="{{ old('no_hp', $siswa->no_hp) }}" required class="mt-1 w-full border rounded-lg p-2">
        </label>
        <div class="flex justify-end gap-2">
            <a href="{{ route('siswas.index') }}" class="border px-4 py-2 rounded-lg">Batal</a>
            <button class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-900">Perbarui</button>
        </div>
    </form>
</div>
@endsection
