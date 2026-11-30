@extends('layouts.app')

@section('title', 'Data Kunjungan UKS')

@section('content')
    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Riwayat Kesehatan</p>
            <h1 class="mt-1 text-2xl font-semibold text-gray-900">Riwayat Kunjungan UKS</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola kunjungan dan riwayat perawatan dengan mudah dan cepat.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('export.kunjungans.pdf') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Export PDF</a>
            <a href="{{ route('kunjungans.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kunjungan
            </a>
        </div>
    </div>

    {{-- Pencarian Data --}}
    <div class="mb-5 rounded-lg border border-gray-200 bg-white p-4">
        <form method="GET" action="{{ route('kunjungans.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="search" class="mb-1.5 block text-xs font-medium uppercase tracking-wider text-gray-500">Pencarian Data</label>
                <input id="search" type="search" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama siswa, kelas, keluhan, tanggal, atau obat..."
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-800 outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100">
            </div>
            <div class="flex gap-2">
                @if(request()->filled('search'))
                    <a href="{{ route('kunjungans.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Reset</a>
                @endif
                <button type="submit" class="rounded-lg bg-green-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-green-800">Cari</button>
            </div>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Tanggal</th>
                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Siswa</th>
                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Keluhan</th>
                    <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($kunjungans as $kunjungan)
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-5 py-4 text-gray-700">
                            {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->translatedFormat('d M Y') }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-medium text-gray-900">{{ $kunjungan->siswa->nama }}</div>
                            <div class="text-xs text-gray-500">Kelas {{ $kunjungan->siswa->kelas }} &bull; {{ $kunjungan->siswa->jurusan }}</div>
                        </td>
                        <td class="px-5 py-4 text-gray-700">{{ $kunjungan->keluhan }}</td>
                        <td class="whitespace-nowrap px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('kunjungans.edit', $kunjungan) }}"
                                   class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                    Edit
                                </a>
                                <form action="{{ route('kunjungans.destroy', $kunjungan) }}" method="POST"
                                      onsubmit="return confirm('Hapus kunjungan?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-400">
                            Belum ada data kunjungan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
