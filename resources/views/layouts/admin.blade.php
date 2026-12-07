<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin')</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-slate-100 text-gray-900 antialiased">
    <header class="bg-slate-900 text-white shadow">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <span class="rounded bg-indigo-600 px-2 py-1 text-xs font-semibold uppercase tracking-wide">Admin</span>
                <h1 class="text-lg font-semibold sm:text-xl">Panel Admin Absensi</h1>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <span class="font-medium">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md bg-slate-700 px-3 py-1.5 font-medium text-white transition hover:bg-slate-600">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <nav class="bg-slate-800" aria-label="Menu admin">
            @php
                // Tambah link baru cukup di array ini — tidak menambah lebar nav bar.
                $menus = [
                    ['label' => 'Data Master', 'items' => [
                        ['route' => 'admin.sites', 'label' => 'Site', 'active' => 'admin.sites*'],
                        ['route' => 'admin.employees', 'label' => 'Karyawan', 'active' => 'admin.employees*'],
                    ]],
                    ['label' => 'Pengguna', 'items' => [
                        ['route' => 'admin.users', 'label' => 'Manajemen User', 'active' => 'admin.users*'],
                    ]],
                ];
            @endphp

            <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-4 gap-y-1 px-4 py-2 text-sm">
                <a href="{{ route('admin.attendance') }}"
                    @class([
                        'rounded px-2 py-1 transition',
                        'bg-slate-700 font-semibold text-white' => request()->routeIs('admin.attendance'),
                        'text-slate-300 hover:text-white' => ! request()->routeIs('admin.attendance'),
                    ])>Absensi</a>

                @foreach ($menus as $menu)
                    @php
                        $groupActive = collect($menu['items'])->contains(fn ($item) => request()->routeIs($item['active']));
                    @endphp
                    {{-- name= sama menjadikan grup accordion eksklusif: buka satu, yang lain menutup. --}}
                    <details name="admin-nav" class="group relative">
                        <summary
                            @class([
                                'flex cursor-pointer list-none items-center gap-1 rounded px-2 py-1 transition select-none [&::-webkit-details-marker]:hidden',
                                'bg-slate-700 font-semibold text-white' => $groupActive,
                                'text-slate-300 hover:text-white' => ! $groupActive,
                            ])>
                            {{ $menu['label'] }}
                            <span class="text-xs transition group-open:rotate-180" aria-hidden="true">&#9662;</span>
                        </summary>

                        <div class="mt-1 w-56 rounded-lg bg-slate-800 py-1 shadow-lg ring-1 ring-slate-700 sm:absolute sm:left-0">
                            @foreach ($menu['items'] as $item)
                                <a href="{{ route($item['route']) }}"
                                    @class([
                                        'block px-3 py-2 transition',
                                        'bg-slate-700 font-semibold text-white' => request()->routeIs($item['active']),
                                        'text-slate-300 hover:bg-slate-700 hover:text-white' => ! request()->routeIs($item['active']),
                                    ])>{{ $item['label'] }}</a>
                            @endforeach
                        </div>
                    </details>
                @endforeach
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6">
        @include('partials.flash')
        @yield('content')
    </main>
</body>
</html>
