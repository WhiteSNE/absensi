<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Absensi Karyawan')</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
    <header class="bg-indigo-700 text-white shadow">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-lg font-semibold sm:text-xl">Absensi Karyawan</h1>
            <div class="flex items-center gap-4 text-sm text-indigo-100">
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.attendance') }}"
                            class="rounded-md bg-indigo-800 px-3 py-1.5 font-medium text-white transition hover:bg-indigo-900">
                            Dashboard Admin
                        </a>
                    @endif
                    <span class="font-medium text-white">
                        {{ auth()->user()->name }}@if (auth()->user()->is_admin) (Admin)@endif
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md bg-indigo-800 px-3 py-1.5 font-medium text-white transition hover:bg-indigo-900">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="rounded-md bg-white px-4 py-1.5 font-semibold text-indigo-700 transition hover:bg-indigo-50">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6">
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                <ul class="list-inside list-disc space-y-1">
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
