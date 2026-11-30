<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem UKS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <div class="flex items-center justify-center gap-3 mb-6">
            <img src="{{ asset('images/uks.webp') }}" alt="Logo UKS" class="h-14 w-14 rounded bg-white object-contain">
            <h1 class="text-xl font-bold text-slate-800">Daftar Akun UKS</h1>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-slate-100 border border-slate-300 text-slate-700 px-4 py-3 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf
            <label class="block text-sm font-medium">Nama
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-700">
            </label>
            <label class="block text-sm font-medium">Email
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-700">
            </label>
            <label class="block text-sm font-medium">Password
                <input type="password" name="password" required minlength="8"
                       class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-700">
            </label>
            <label class="block text-sm font-medium">Konfirmasi Password
                <input type="password" name="password_confirmation" required minlength="8"
                       class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-700">
            </label>
            <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white font-medium py-2 rounded-lg">
                Daftar
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-green-700 hover:text-green-800">Masuk</a>
        </p>
    </div>
</body>
</html>
