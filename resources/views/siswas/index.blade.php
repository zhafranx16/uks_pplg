@extends('layouts.app')
@section('title', 'Data Siswa - UKS')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Data Master</p>
        <h1 class="mt-1 text-2xl font-semibold text-gray-900">Data Siswa</h1>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('export.siswas.pdf') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Export PDF</a>
        <a href="{{ route('siswas.create') }}" class="inline-flex items-center justify-center rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-900">+ Tambah Siswa</a>
    </div>
</div>
<div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50">
        <tr>
            <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nama</th>
            <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Kelas</th>
            <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Jurusan</th>
            <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Jenis Kelamin</th>
            <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">No. HP</th>
            <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($siswas as $siswa)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-4 text-gray-900">{{ $siswa->nama }}</td>
                <td class="px-5 py-4 text-gray-700">{{ $siswa->kelas }}</td>
                <td class="px-5 py-4 text-gray-700">{{ $siswa->jurusan }}</td>
                <td class="px-5 py-4 text-gray-700">{{ $siswa->jenis_kelamin === 'L' || $siswa->jenis_kelamin === 'Laki-laki' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td class="px-5 py-4 text-gray-700">{{ $siswa->no_hp }}</td>
                <td class="px-5 py-4 text-right whitespace-nowrap">
                    <a href="{{ route('siswas.edit', $siswa) }}" class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Edit</a>
                    <form action="{{ route('siswas.destroy', $siswa) }}" method="POST" class="inline ml-1" onsubmit="return confirm('Hapus data siswa?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada data siswa.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
