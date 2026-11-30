<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem UKS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <div class="flex items-center justify-center gap-3 mb-6">
            <img src="{{ asset('images/uks.webp') }}" alt="Logo UKS" class="h-14 w-14 rounded bg-white object-contain">
            <h1 class="text-xl font-bold text-slate-800">Sistem Informasi UKS</h1>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
            @csrf
            <label class="block text-sm font-medium">Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-700">
            </label>
            <label class="block text-sm font-medium">Password
                <input type="password" name="password" required
                       class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-700">
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="rounded"> Ingat saya
            </label>
            <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white font-medium py-2 rounded-lg">
                Masuk
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-green-700 hover:text-green-800">Daftar</a>
        </p>
    </div>
</body>
</html>
