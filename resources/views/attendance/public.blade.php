@extends('layouts.app')

@section('title', 'Absensi Karyawan')

@section('content')
    <section class="mb-6 rounded-xl bg-white p-4 shadow sm:p-6">
        <h2 class="mb-1 text-base font-semibold sm:text-lg">Absensi Karyawan</h2>
        <p class="mb-4 text-sm text-gray-500">
            Ketik nama lengkap atau ID karyawan, lalu tekan <span class="font-medium">Absen Masuk</span> atau
            <span class="font-medium">Absen Pulang</span>.
        </p>

        <form method="POST" action="{{ route('attendance.public.clock-in') }}" class="space-y-4">
            @csrf
            <div>
                <label for="identifier" class="mb-1 block text-sm font-medium">Nama atau ID Karyawan</label>
                <input type="text" id="identifier" name="identifier" required autofocus
                    value="{{ old('identifier', $identifier) }}"
                    placeholder="Contoh: Budi Santoso atau OS-2026-001"
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-base focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                @error('identifier')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <button type="submit" formaction="{{ route('attendance.public.clock-in') }}"
                    class="w-full rounded-lg bg-green-600 px-6 py-4 text-base font-semibold text-white shadow transition hover:bg-green-700 focus:ring-4 focus:ring-green-200 focus:outline-none">
                    Absen Masuk
                </button>
                <button type="submit" formaction="{{ route('attendance.public.clock-out') }}"
                    class="w-full rounded-lg bg-orange-600 px-6 py-4 text-base font-semibold text-white shadow transition hover:bg-orange-700 focus:ring-4 focus:ring-orange-200 focus:outline-none">
                    Absen Pulang
                </button>
            </div>
        </form>
    </section>

    @if ($employee)
        <section class="rounded-xl bg-white p-4 shadow sm:p-6">
            <div class="mb-4">
                <h2 class="text-base font-semibold sm:text-lg">Riwayat Absensi</h2>
                <p class="mt-1 text-sm text-gray-600">
                    <span class="font-medium text-gray-900">{{ $employee->full_name }}</span>
                    ({{ $employee->employee_code }}) &middot; {{ $employee->site?->name }}
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">
                        <tr>
                            <th class="px-3 py-3">Tanggal</th>
                            <th class="px-3 py-3">Site</th>
                            <th class="px-3 py-3">Jam Masuk</th>
                            <th class="px-3 py-3">Jam Pulang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($attendances as $attendance)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3 whitespace-nowrap">{{ $attendance->attendance_date->format('d/m/Y') }}</td>
                                <td class="px-3 py-3 whitespace-nowrap">{{ $attendance->site->name }}</td>
                                <td class="px-3 py-3 whitespace-nowrap">{{ $attendance->clock_in_at->format('H:i') }}</td>
                                <td class="px-3 py-3 whitespace-nowrap">
                                    @if ($attendance->clock_out_at)
                                        {{ $attendance->clock_out_at->format('H:i') }}
                                    @else
                                        <span class="text-red-500">Belum Pulang</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-6 text-center text-gray-500">Belum ada riwayat absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $attendances->links() }}
            </div>
        </section>
    @elseif (is_string($identifier) && trim($identifier) !== '')
        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-6 text-sm text-yellow-800" role="alert">
            Karyawan "{{ $identifier }}" tidak ditemukan. Periksa kembali nama lengkap atau ID karyawan.
        </div>
    @endif
@endsection
