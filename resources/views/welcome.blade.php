<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi UKS')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <nav class="bg-emerald-700 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('kunjungans.index') }}" class="font-bold text-lg tracking-wide">
                Sistem Informasi UKS
            </a>
            <div class="flex items-center gap-2 text-sm font-medium">
                <a href="{{ route('kunjungans.index') }}"
                   class="px-3 py-1.5 rounded hover:bg-emerald-600 {{ request()->routeIs('kunjungans.*') ? 'bg-emerald-800' : '' }}">
                    Kunjungan
                </a>
                <a href="{{ route('siswas.index') }}"
                   class="px-3 py-1.5 rounded hover:bg-emerald-600 {{ request()->routeIs('siswas.*') ? 'bg-emerald-800' : '' }}">
                    Data Siswa
                </a>
                <a href="{{ route('obats.index') }}"
                   class="px-3 py-1.5 rounded hover:bg-emerald-600 {{ request()->routeIs('obats.*') ? 'bg-emerald-800' : '' }}">
                    Data Obat
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-rose-100 border border-rose-300 text-rose-800 px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">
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