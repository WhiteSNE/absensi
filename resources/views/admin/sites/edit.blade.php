@extends('layouts.admin')

@section('title', 'Edit Site')

@section('content')
    <section class="mx-auto w-full max-w-3xl rounded-xl bg-white p-4 shadow sm:p-6">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold sm:text-lg">Edit Site</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $site->code }} — {{ $site->name }}</p>
            </div>
            <a href="{{ route('admin.sites') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                &larr; Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('admin.sites.update', $site) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="code" class="mb-1 block text-sm font-medium">Kode Site</label>
                <input type="text" id="code" name="code" required maxlength="20" value="{{ old('code', $site->code) }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
            </div>

            <div>
                <label for="name" class="mb-1 block text-sm font-medium">Nama Site</label>
                <input type="text" id="name" name="name" required maxlength="100" value="{{ old('name', $site->name) }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
            </div>

            <div>
                <label for="address" class="mb-1 block text-sm font-medium">Alamat (opsional)</label>
                <input type="text" id="address" name="address" maxlength="255" value="{{ old('address', $site->address) }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.sites') }}"
                    class="w-full rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50 sm:w-auto">
                    Batal
                </a>
            </div>
        </form>
    </section>
@endsection
