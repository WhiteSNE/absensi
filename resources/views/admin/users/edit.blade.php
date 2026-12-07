@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
    <section class="mx-auto w-full max-w-3xl rounded-xl bg-white p-4 shadow sm:p-6">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold sm:text-lg">Edit Akun Pengguna</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $user->email }}</p>
            </div>
            <a href="{{ route('admin.users') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                &larr; Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1 block text-sm font-medium">Nama</label>
                    <input type="text" id="name" name="name" required value="{{ old('name', $user->name) }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="email" class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" id="email" name="email" required value="{{ old('email', $user->email) }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="password" class="mb-1 block text-sm font-medium">Password Baru (opsional)</label>
                    <input type="password" id="password" name="password" autocomplete="new-password"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                    <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah password.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium">Ulangi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="employee_id" class="mb-1 block text-sm font-medium">Tautkan ke Karyawan (opsional)</label>
                    <select id="employee_id" name="employee_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                        <option value="">— Tidak ditautkan —</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}"
                                @selected((int) old('employee_id', $user->employee_id) === $employee->id)
                                @disabled($linkedEmployeeIds->contains($employee->id))>
                                {{ $employee->employee_code }} — {{ $employee->full_name }} ({{ $employee->site?->name }})
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Karyawan yang sudah punya akun lain tidak bisa dipilih.</p>
                </div>

                <div class="flex items-end">
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input type="checkbox" name="is_admin" value="1"
                            @checked(old('is_admin', $user->is_admin))
                            @disabled(auth()->user()->is($user))>
                        Jadikan admin
                    </label>
                </div>
            </div>

            @if (auth()->user()->is($user))
                <p class="text-xs text-gray-500">Anda sedang mengedit akun sendiri, jadi status admin tidak bisa dicabut.</p>
            @endif

            <div class="flex flex-col gap-2 sm:flex-row">
                <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.users') }}"
                    class="w-full rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50 sm:w-auto">
                    Batal
                </a>
            </div>
        </form>
    </section>
@endsection
