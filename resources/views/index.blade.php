@extends('layouts.app')

@section('title', 'Data Obat - Sistem Informasi UKS')

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-green-700">Persediaan</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-800">Data Obat</h1>
        </div>

        <a href="{{ route('obats.create') }}"
           class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
            + Tambah Obat
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="w-full border-collapse text-left text-sm">
            <thead class="border-b border-slate-200 bg-green-50/70 text-xs uppercase text-green-900">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Nama Obat</th>
                    <th class="px-4 py-3">Satuan</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Keterangan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($obats as $obat)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-slate-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $obat->nama_obat }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $obat->satuan ?? '-' }}</td>
                        <td class="px-4 py-3 font-semibold {{ $obat->stok <= 5 ? 'text-red-700' : 'text-slate-900' }}">
                            {{ $obat->stok }}
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $obat->keterangan ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('obats.edit', $obat) }}"
                                   class="rounded-md border border-green-200 bg-white px-3 py-1 text-xs font-medium text-green-800 hover:bg-green-50">
                                    Edit
                                </a>
                                <form action="{{ route('obats.destroy', $obat) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data obat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-md border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                            Belum ada data obat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection