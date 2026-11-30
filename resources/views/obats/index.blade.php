@extends('layouts.app')

@section('title', 'Data Obat - Sistem Informasi UKS')

@section('content')
    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Persediaan</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-800">Data Obat</h1>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('export.obats.pdf') }}"
               class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Export PDF
            </a>
            <a href="{{ route('obats.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Obat
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <div class="mb-5 rounded-lg border border-gray-200 bg-white p-4">
        <form method="GET" action="{{ route('obats.index') }}" class="grid gap-3 md:grid-cols-12 md:items-end">
            <div class="md:col-span-4">
                <label for="search" class="mb-1.5 block text-xs font-medium uppercase tracking-wider text-gray-500">Pencarian
                </label>
                <input id="search" type="search" name="search" value="{{ request('search') }}"
                       placeholder="Nama, kategori, atau satuan..."
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100">
            </div>
            <div class="md:col-span-3">
                <label for="kategori" class="mb-1.5 block text-xs font-medium uppercase tracking-wider text-gray-500">Kategori
                </label>
                <select id="kategori" name="kategori"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kategori)
                        <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="satuan" class="mb-1.5 block text-xs font-medium uppercase tracking-wider text-gray-500">Satuan
                </label>
                <select id="satuan" name="satuan"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100">
                    <option value="">Semua</option>
                    @foreach($satuanList as $satuan)
                        <option value="{{ $satuan }}" @selected(request('satuan') === $satuan)>{{ $satuan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <label for="status_stok" class="mb-1.5 block text-xs font-medium uppercase tracking-wider text-gray-500">Status
                    Stok</label>
                <select id="status_stok" name="status_stok"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-green-600 focus:ring-4 focus:ring-green-100">
                    <option value="">Semua Status</option>
                    <option value="habis" @selected(request('status_stok') === 'habis')>Habis (0)</option>
                    <option value="menipis" @selected(request('status_stok') === 'menipis')>Menipis (1–5)</option>
                    <option value="tersedia" @selected(request('status_stok') === 'tersedia')>Tersedia (&gt;5)
                    </option>
                </select>
            </div>
            <div class="flex gap-2 md:col-span-12 md:justify-end">
                @if(request()->hasAny(['search', 'kategori', 'satuan', 'status_stok']))
                    <a href="{{ route('obats.index') }}"
                       class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                @endif
                <button type="submit"
                        class="rounded-lg bg-green-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-green-800">
                    Cari &amp; Filter
                </button>
            </div>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">#</th>
                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nama Obat</th>
                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Kategori</th>
                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Satuan</th>
                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Stok</th>
                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Kadaluarsa</th>
                    <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($obats as $obat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-4 text-slate-500">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4 font-medium text-slate-900">{{ $obat->nama_obat }}</td>
                        <td class="px-5 py-4 text-slate-700">{{ $obat->kategori ?? '-' }}</td>
                        <td class="px-5 py-4 text-slate-700">{{ $obat->satuan }}</td>
                        <td class="px-5 py-4 font-semibold text-slate-900">
                            {{ $obat->stok }}
                        </td>
                        <td class="px-5 py-4 text-slate-700">{{ optional($obat->tanggal_kadaluarsa)->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('obats.edit', $obat) }}"
                                   class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                    Edit
                                </a>
                                <form action="{{ route('obats.destroy', $obat) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data obat ini?')">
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
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-400">
                            Belum ada data obat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
