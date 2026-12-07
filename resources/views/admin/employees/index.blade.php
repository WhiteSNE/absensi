@extends('layouts.admin')

@section('title', 'Manajemen Karyawan')

@section('content')
    <section class="mb-6 rounded-xl bg-white p-4 shadow sm:p-6">
        <h2 class="mb-1 text-base font-semibold sm:text-lg">Tambah Karyawan</h2>
        <p class="mb-4 text-sm text-gray-500">
            Kode karyawan dipakai untuk login (ID karyawan) jika akunnya ditautkan.
        </p>

        <form method="POST" action="{{ route('admin.employees.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="employee_code" class="mb-1 block text-sm font-medium">Kode Karyawan</label>
                    <input type="text" id="employee_code" name="employee_code" required maxlength="30"
                        value="{{ old('employee_code') }}" placeholder="OS-2026-006"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="full_name" class="mb-1 block text-sm font-medium">Nama Lengkap</label>
                    <input type="text" id="full_name" name="full_name" required maxlength="150"
                        value="{{ old('full_name') }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="site_id" class="mb-1 block text-sm font-medium">Site</label>
                    <select id="site_id" name="site_id" required
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                        <option value="">— Pilih site —</option>
                        @foreach ($sites as $site)
                            <option value="{{ $site->id }}" @selected((int) old('site_id') === $site->id)>
                                {{ $site->code }} — {{ $site->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                        Aktif
                    </label>
                </div>
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto">
                Simpan Karyawan
            </button>
        </form>
    </section>

    <section class="rounded-xl bg-white p-4 shadow sm:p-6">
        <h2 class="mb-4 text-base font-semibold sm:text-lg">Daftar Karyawan</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">
                    <tr>
                        <th class="px-3 py-3">Kode</th>
                        <th class="px-3 py-3">Nama</th>
                        <th class="px-3 py-3">Site</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3">Absensi</th>
                        <th class="px-3 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($employees as $employee)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3 whitespace-nowrap font-medium">{{ $employee->employee_code }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $employee->full_name }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                {{ $employee->site?->name ?? '—' }}
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                @if ($employee->is_active)
                                    <span class="rounded bg-green-100 px-2 py-1 text-xs font-semibold text-green-700">Aktif</span>
                                @else
                                    <span class="rounded bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-700">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $employee->attendances_count }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.employees.edit', $employee) }}"
                                        class="font-medium text-indigo-600 hover:text-indigo-800">Edit</a>
                                    <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}"
                                        onsubmit="return confirm('Hapus karyawan ' + @js($employee->employee_code) + '?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-gray-500">Belum ada karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $employees->links() }}
        </div>
    </section>
@endsection
