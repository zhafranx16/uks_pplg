<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi UKS')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-white text-slate-800">
    {{-- Navbar monokrom --}}
    <nav class="border-b border-green-800 bg-green-600 text-white shadow-sm">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3">
            <a href="{{ route('kunjungans.index') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/uks.webp') }}" alt="Logo UKS" class="h-11 w-11 object-contain">
                <div>
                    <span class="block text-base font-semibold leading-tight">Sistem Informasi UKS</span>
                    <span class="block text-xs text-green-100">Pengelolaan data kesehatan siswa</span>
                </div>
            </a>

            <div class="flex flex-wrap items-center justify-end gap-2 text-sm">
                <nav class="flex items-center gap-1" aria-label="Navigasi utama">
                    <a href="{{ route('kunjungans.index') }}"
                       class="rounded-md px-3 py-2 {{ request()->routeIs('kunjungans.*') ? 'bg-green-800 font-medium' : 'text-green-50 hover:bg-green-500' }}">Kunjungan</a>
                    <a href="{{ route('siswas.index') }}"
                       class="rounded-md px-3 py-2 {{ request()->routeIs('siswas.*') ? 'bg-green-800 font-medium' : 'text-green-50 hover:bg-green-500' }}">Siswa</a>
                    <a href="{{ route('obats.index') }}"
                       class="rounded-md px-3 py-2 {{ request()->routeIs('obats.*') ? 'bg-green-800 font-medium' : 'text-green-50 hover:bg-green-500' }}">Obat</a>
                </nav>

                <div class="flex items-center gap-2 sm:ml-2">
                    <span class="max-w-32 truncate rounded-md bg-white/15 px-2.5 py-1 text-xs font-medium text-green-50" title="{{ auth()->user()->name }}">
                        {{ auth()->user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-md border border-green-200 px-3 py-2 text-sm text-white hover:bg-white hover:text-green-800">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

