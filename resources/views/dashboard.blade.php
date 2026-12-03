<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — SI-PANTAS</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center">
    <div class="text-center">
        <h1 class="text-2xl font-bold text-slate-800 mb-2">Dashboard SI-PANTAS</h1>
        <p class="text-slate-500 mb-1">Selamat datang, <strong>{{ Auth::user()->nama }}</strong></p>
        <p class="text-sm text-slate-400 mb-6">{{ Auth::user()->jabatan?->nama ?? 'Sekretaris' }} — {{ Auth::user()->kantor()?->nama }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                Keluar
            </button>
        </form>
    </div>
</body>
</html>
