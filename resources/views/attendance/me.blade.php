@extends('layouts.user')

@section('title', 'Absensi Saya')

@section('content')
    @if (! $employee)
        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-6 text-sm text-yellow-800" role="alert">
            Akun Anda belum ditautkan ke data karyawan. Hubungi admin untuk menautkan akun.
        </div>
    @else
        <section class="mb-6 rounded-xl bg-white p-4 shadow sm:p-6">
            <h2 class="mb-1 text-base font-semibold sm:text-lg">Absensi Saya</h2>
            <p class="mb-4 text-sm text-gray-600">
                <span class="font-medium text-gray-900">{{ $employee->full_name }}</span>
                ({{ $employee->employee_code }}) &middot; {{ $employee->site?->name }}
            </p>

            <form method="POST" action="{{ route('attendance.me.clock-in') }}">
                @csrf

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <button type="submit" formaction="{{ route('attendance.me.clock-in') }}"
                        class="w-full rounded-lg bg-green-600 px-6 py-4 text-base font-semibold text-white shadow transition hover:bg-green-700 focus:ring-4 focus:ring-green-200 focus:outline-none">
                        Absen Masuk
                    </button>
                    <button type="submit" formaction="{{ route('attendance.me.clock-out') }}"
                        class="w-full rounded-lg bg-orange-600 px-6 py-4 text-base font-semibold text-white shadow transition hover:bg-orange-700 focus:ring-4 focus:ring-orange-200 focus:outline-none">
                        Absen Pulang
                    </button>
                </div>
            </form>
        </section>

        <section class="rounded-xl bg-white p-4 shadow sm:p-6">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <h2 class="text-base font-semibold sm:text-lg">Riwayat Absensi Saya</h2>

                <form method="GET" action="{{ route('attendance.me') }}" class="flex flex-col gap-2 sm:flex-row sm:items-end">
                    <div>
                        <label for="date" class="mb-1 block text-xs font-medium text-gray-600">Tanggal</label>
                        <input type="date" id="date" name="date" value="{{ $date }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                    </div>
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Filter
                    </button>
                    @if ($date)
                        <a href="{{ route('attendance.me') }}"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                            Reset
                        </a>
                    @endif
                </form>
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
    @endif
@endsection
