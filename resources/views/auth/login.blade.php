<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Absensi Karyawan</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
    <header class="bg-indigo-700 text-white shadow">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-lg font-semibold sm:text-xl">Absensi Karyawan</h1>
            <span class="text-sm text-indigo-100">{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
        <section class="mx-auto w-full max-w-md rounded-xl bg-white p-6 shadow sm:p-8">
            <h2 class="mb-1 text-lg font-semibold">Masuk</h2>
            <p class="mb-6 text-sm text-gray-500">Gunakan ID karyawan atau email beserta password.</p>

            @if (session('status'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="alert">
                    {{ session('status') }}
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

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1 block text-sm font-medium">ID Karyawan atau Email</label>
                    <input id="email" type="text" name="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username" placeholder="OS-2026-001 atau email@example.com"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-base focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="password" class="mb-1 block text-sm font-medium">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-base focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                @if (Route::has('password.request'))
                    <div class="text-right">
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                            Lupa password?
                        </a>
                    </div>
                @endif

                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="remember" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    Ingat saya
                </label>

                <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow transition hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 focus:outline-none">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center text-sm">
                <a href="{{ route('home') }}" class="font-medium text-indigo-600 hover:text-indigo-800">
                    &larr; Kembali ke halaman absensi
                </a>
            </p>
        </section>
    </main>
</body>
</html>
