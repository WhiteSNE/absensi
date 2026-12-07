<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function clockIn(Employee $employee): Attendance
    {
        $now = Carbon::now();
        $date = $now->toDateString();

        $existing = Attendance::where('employee_id', $employee->id)
            ->onDate($date)
            ->first();

        if ($existing) {
            throw ValidationException::withMessages([
                'attendance' => 'Karyawan sudah absen masuk hari ini.',
            ]);
        }

        try {
            return Attendance::create([
                'employee_id' => $employee->id,
                'site_id' => $employee->site_id,
                'attendance_date' => $date,
                'clock_in_at' => $now,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Dua request bersamaan lolos cek di atas; unique index yang menang.
            throw ValidationException::withMessages([
                'attendance' => 'Karyawan sudah absen masuk hari ini.',
            ]);
        }
    }

    public function clockOut(Employee $employee): Attendance
    {
        return DB::transaction(function () use ($employee) {
            $now = Carbon::now();

            // Shift malam bisa masuk sebelum tengah malam dan pulang sesudahnya.
            $attendance = Attendance::where('employee_id', $employee->id)
                ->whereNull('clock_out_at')
                ->where('clock_in_at', '>=', $now->copy()->subDay())
                ->orderByDesc('clock_in_at')
                ->lockForUpdate()
                ->first();

            if ($attendance === null) {
                $clockedOutToday = Attendance::where('employee_id', $employee->id)
                    ->onDate($now->toDateString())
                    ->whereNotNull('clock_out_at')
                    ->exists();

                throw ValidationException::withMessages([
                    'attendance' => $clockedOutToday
                        ? 'Karyawan sudah absen pulang hari ini.'
                        : 'Karyawan belum absen masuk hari ini.',
                ]);
            }

            $attendance->update(['clock_out_at' => $now]);

            return $attendance;
        });
    }
}
