@extends('layouts.admin')

@section('title', 'Manajemen Site')

@section('content')
    <section class="mb-6 rounded-xl bg-white p-4 shadow sm:p-6">
        <h2 class="mb-1 text-base font-semibold sm:text-lg">Tambah Site</h2>
        <p class="mb-4 text-sm text-gray-500">Kode site harus unik, mis. <span class="font-medium">SITE-JKT-01</span>.</p>

        <form method="POST" action="{{ route('admin.sites.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="code" class="mb-1 block text-sm font-medium">Kode Site</label>
                    <input type="text" id="code" name="code" required maxlength="20" value="{{ old('code') }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="name" class="mb-1 block text-sm font-medium">Nama Site</label>
                    <input type="text" id="name" name="name" required maxlength="100" value="{{ old('name') }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="address" class="mb-1 block text-sm font-medium">Alamat (opsional)</label>
                    <input type="text" id="address" name="address" maxlength="255" value="{{ old('address') }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto">
                Simpan Site
            </button>
        </form>
    </section>

    <section class="rounded-xl bg-white p-4 shadow sm:p-6">
        <h2 class="mb-4 text-base font-semibold sm:text-lg">Daftar Site</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">
                    <tr>
                        <th class="px-3 py-3">Kode</th>
                        <th class="px-3 py-3">Nama</th>
                        <th class="px-3 py-3">Alamat</th>
                        <th class="px-3 py-3">Karyawan</th>
                        <th class="px-3 py-3">Absensi</th>
                        <th class="px-3 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($sites as $site)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3 whitespace-nowrap font-medium">{{ $site->code }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $site->name }}</td>
                            <td class="px-3 py-3">{{ $site->address ?: '—' }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $site->employees_count }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $site->attendances_count }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.sites.edit', $site) }}"
                                        class="font-medium text-indigo-600 hover:text-indigo-800">Edit</a>
                                    <form method="POST" action="{{ route('admin.sites.destroy', $site) }}"
                                        onsubmit="return confirm('Hapus site ' + @js($site->code) + '?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-gray-500">Belum ada site.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $sites->links() }}
        </div>
    </section>
@endsection
