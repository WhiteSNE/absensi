<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Karyawan')</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-slate-100 text-gray-900 antialiased">
    <header class="bg-blue-700 text-white shadow">
        <div class="mx-auto flex max-w-4xl flex-col gap-2 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-lg font-semibold sm:text-xl">Portal Karyawan</h1>
                <p class="text-xs text-blue-100">Absensi Karyawan</p>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <span class="font-medium">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md bg-blue-800 px-3 py-1.5 font-medium text-white transition hover:bg-blue-900">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-6">
        @include('partials.flash')
        @yield('content')
    </main>
</body>
</html>
