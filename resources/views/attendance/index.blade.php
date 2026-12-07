@extends('layouts.admin')

@section('title', 'Absensi Karyawan')

@section('content')
    <section class="mb-6 rounded-xl bg-white p-4 shadow sm:p-6">
        <h2 class="mb-1 text-base font-semibold sm:text-lg">Absen Karyawan (Admin)</h2>
        <p class="mb-4 text-sm text-gray-500">Pilih nama karyawan lalu tekan tombol Absen Masuk atau Absen Pulang.</p>

        <form method="POST" action="{{ route('attendance.clock-in') }}" class="space-y-4">
            @csrf
            <div>
                <label for="employee_id" class="mb-1 block text-sm font-medium">Karyawan</label>
                <select id="employee_id" name="employee_id" required
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-base focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                            {{ $employee->full_name }} ({{ $employee->employee_code }}) - {{ $employee->site->name }}
                        </option>
                    @endforeach
                </select>
                @error('employee_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <button type="submit" formaction="{{ route('attendance.clock-in') }}"
                    class="w-full rounded-lg bg-green-600 px-6 py-4 text-base font-semibold text-white shadow transition hover:bg-green-700 focus:ring-4 focus:ring-green-200 focus:outline-none">
                    Absen Masuk
                </button>
                <button type="submit" formaction="{{ route('attendance.clock-out') }}"
                    class="w-full rounded-lg bg-orange-600 px-6 py-4 text-base font-semibold text-white shadow transition hover:bg-orange-700 focus:ring-4 focus:ring-orange-200 focus:outline-none">
                    Absen Pulang
                </button>
            </div>
        </form>
    </section>

    <section class="rounded-xl bg-white p-4 shadow sm:p-6">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <h2 class="text-base font-semibold sm:text-lg">Riwayat Absensi</h2>

            <form method="GET" action="{{ route('admin.attendance') }}" class="flex flex-col gap-2 sm:flex-row sm:items-end">
                <div>
                    <label for="date" class="mb-1 block text-xs font-medium text-gray-600">Tanggal</label>
                    <input type="date" id="date" name="date" value="{{ $date }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                </div>
                <div>
                    <label for="site_id" class="mb-1 block text-xs font-medium text-gray-600">Site</label>
                    <select id="site_id" name="site_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                        <option value="">Semua Site</option>
                        @foreach ($sites as $site)
                            <option value="{{ $site->id }}" @selected($siteId == $site->id)>{{ $site->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    Filter
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">
                    <tr>
                        <th class="px-3 py-3">Nama Karyawan</th>
                        <th class="px-3 py-3">ID Karyawan</th>
                        <th class="px-3 py-3">Site</th>
                        <th class="px-3 py-3">Tanggal</th>
                        <th class="px-3 py-3">Jam Masuk</th>
                        <th class="px-3 py-3">Jam Pulang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($attendances as $attendance)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3 font-medium whitespace-nowrap">{{ $attendance->employee->full_name }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $attendance->employee->employee_code }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $attendance->site->name }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $attendance->attendance_date->format('d/m/Y') }}</td>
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
                            <td colspan="6" class="px-3 py-6 text-center text-gray-500">Belum ada data absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $attendances->links() }}
        </div>
    </section>
@endsection
