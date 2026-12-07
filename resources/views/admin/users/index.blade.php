@extends('layouts.admin')

@section('title', 'Manajemen User')

@section('content')
    <section class="mb-6 rounded-xl bg-white p-4 shadow sm:p-6">
        <h2 class="mb-1 text-base font-semibold sm:text-lg">Tambah Akun Pengguna</h2>
        <p class="mb-4 text-sm text-gray-500">
            Tautkan akun ke karyawan agar bisa absen di halaman <span class="font-medium">/me</span>.
            Akun admin tidak perlu ditautkan.
        </p>

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1 block text-sm font-medium">Nama</label>
                    <input type="text" id="name" name="name" required value="{{ old('name') }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="email" class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" id="email" name="email" required value="{{ old('email') }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="password" class="mb-1 block text-sm font-medium">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium">Ulangi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="employee_id" class="mb-1 block text-sm font-medium">Tautkan ke Karyawan (opsional)</label>
                    <select id="employee_id" name="employee_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                        <option value="">— Tidak ditautkan —</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" @disabled($linkedEmployeeIds->contains($employee->id))>
                                {{ $employee->employee_code }} — {{ $employee->full_name }} ({{ $employee->site?->name }})
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Karyawan yang sudah punya akun tidak bisa dipilih lagi.</p>
                </div>

                <div class="flex items-end">
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input type="checkbox" name="is_admin" value="1" @checked(old('is_admin'))>
                        Jadikan admin
                    </label>
                </div>
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto">
                Simpan Akun
            </button>
        </form>
    </section>

    <section class="rounded-xl bg-white p-4 shadow sm:p-6">
        <h2 class="mb-4 text-base font-semibold sm:text-lg">Daftar Akun</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">
                    <tr>
                        <th class="px-3 py-3">Nama</th>
                        <th class="px-3 py-3">Email</th>
                        <th class="px-3 py-3">Peran</th>
                        <th class="px-3 py-3">Karyawan</th>
                        <th class="px-3 py-3">Terdaftar</th>
                        <th class="px-3 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3 whitespace-nowrap">{{ $user->name }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $user->email }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                @if ($user->is_admin)
                                    <span class="rounded bg-indigo-100 px-2 py-1 text-xs font-semibold text-indigo-700">Admin</span>
                                @else
                                    <span class="rounded bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-700">User</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                {{ $user->employee ? $user->employee->employee_code.' — '.$user->employee->full_name : '—' }}
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $user->created_at?->format('d/m/Y') }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                    class="font-medium text-indigo-600 hover:text-indigo-800">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-gray-500">Belum ada akun pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </section>
@endsection
