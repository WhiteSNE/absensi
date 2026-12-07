@extends('layouts.admin')

@section('title', 'Edit Karyawan')

@section('content')
    <section class="mx-auto w-full max-w-3xl rounded-xl bg-white p-4 shadow sm:p-6">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold sm:text-lg">Edit Karyawan</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $employee->employee_code }} — {{ $employee->full_name }}</p>
            </div>
            <a href="{{ route('admin.employees') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                &larr; Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('admin.employees.update', $employee) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="employee_code" class="mb-1 block text-sm font-medium">Kode Karyawan</label>
                    <input type="text" id="employee_code" name="employee_code" required maxlength="30"
                        value="{{ old('employee_code', $employee->employee_code) }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="full_name" class="mb-1 block text-sm font-medium">Nama Lengkap</label>
                    <input type="text" id="full_name" name="full_name" required maxlength="150"
                        value="{{ old('full_name', $employee->full_name) }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>

                <div>
                    <label for="site_id" class="mb-1 block text-sm font-medium">Site</label>
                    <select id="site_id" name="site_id" required
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                        @foreach ($sites as $site)
                            <option value="{{ $site->id }}"
                                @selected((int) old('site_id', $employee->site_id) === $site->id)>
                                {{ $site->code }} — {{ $site->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input type="checkbox" name="is_active" value="1"
                            @checked(old('is_active', $employee->is_active))>
                        Aktif
                    </label>
                </div>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.employees') }}"
                    class="w-full rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50 sm:w-auto">
                    Batal
                </a>
            </div>
        </form>
    </section>
@endsection
