<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttendanceRequest;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(private readonly AttendanceService $attendanceService) {}

    /**
     * Admin: riwayat seluruh karyawan.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate(['date' => ['nullable', 'date_format:Y-m-d']]);
        $date = $validated['date'] ?? Carbon::now()->toDateString();
        $siteId = $request->integer('site_id') ?: null;

        $attendances = Attendance::with(['employee', 'site'])
            ->onDate($date)
            ->when($siteId, fn ($query) => $query->where('site_id', $siteId))
            ->orderByDesc('clock_in_at')
            ->paginate(10)
            ->withQueryString();

        return view('attendance.index', [
            'attendances' => $attendances,
            'employees' => Employee::with('site')->where('is_active', true)->orderBy('full_name')->get(),
            'sites' => Site::orderBy('name')->get(),
            'date' => $date,
            'siteId' => $siteId,
        ]);
    }

    /**
     * User: absensi & riwayat milik sendiri.
     */
    public function me(Request $request): View
    {
        $employee = $request->user()->employee?->loadMissing('site');
        $validated = $request->validate(['date' => ['nullable', 'date_format:Y-m-d']]);
        $date = $validated['date'] ?? null;

        $attendances = $employee
            ? Attendance::with('site')
                ->where('employee_id', $employee->id)
                ->when($date, fn ($query) => $query->onDate($date))
                ->orderByDesc('clock_in_at')
                ->paginate(10)
                ->withQueryString()
            : collect();

        return view('attendance.me', [
            'employee' => $employee,
            'attendances' => $attendances,
            'date' => $date,
        ]);
    }

    /**
     * Publik: absensi mandiri dengan mengetik nama atau ID karyawan.
     */
    public function publicIndex(Request $request): View
    {
        $identifier = $request->query('identifier') ?? $request->old('identifier');
        $employee = is_string($identifier) ? $this->findEmployee($identifier) : null;

        $attendances = $employee
            ? Attendance::with('site')
                ->where('employee_id', $employee->id)
                ->orderByDesc('clock_in_at')
                ->paginate(10)
                ->withQueryString()
            : collect();

        return view('attendance.public', [
            'identifier' => $identifier,
            'employee' => $employee?->loadMissing('site'),
            'attendances' => $attendances,
        ]);
    }

    public function publicClockIn(Request $request): RedirectResponse
    {
        $employee = $this->resolveEmployee($request);

        $this->attendanceService->clockIn($employee);

        return redirect()
            ->route('home', ['identifier' => $employee->employee_code])
            ->with('success', "Absen masuk {$employee->full_name} berhasil.");
    }

    public function publicClockOut(Request $request): RedirectResponse
    {
        $employee = $this->resolveEmployee($request);

        $this->attendanceService->clockOut($employee);

        return redirect()
            ->route('home', ['identifier' => $employee->employee_code])
            ->with('success', "Absen pulang {$employee->full_name} berhasil.");
    }

    private function resolveEmployee(Request $request): Employee
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:150'],
        ]);

        $employee = $this->findEmployee($validated['identifier']);

        if ($employee === null) {
            throw ValidationException::withMessages([
                'identifier' => 'Karyawan tidak ditemukan. Ketik nama lengkap atau ID karyawan.',
            ]);
        }

        return $employee;
    }

    private function findEmployee(string $identifier): ?Employee
    {
        $identifier = trim($identifier);

        if ($identifier === '') {
            return null;
        }

        $byCode = Employee::where('is_active', true)
            ->where('employee_code', $identifier)
            ->first();

        if ($byCode !== null) {
            return $byCode;
        }

        $matches = Employee::where('is_active', true)
            ->whereRaw('lower(full_name) = ?', [mb_strtolower($identifier)])
            ->limit(2)
            ->get();

        return $matches->count() === 1 ? $matches->first() : null;
    }

    public function clockIn(StoreAttendanceRequest $request): RedirectResponse
    {
        $employee = Employee::findOrFail($request->integer('employee_id'));

        $this->attendanceService->clockIn($employee);

        return back()->with('success', "Absen masuk {$employee->full_name} berhasil.");
    }

    public function clockOut(StoreAttendanceRequest $request): RedirectResponse
    {
        $employee = Employee::findOrFail($request->integer('employee_id'));

        $this->attendanceService->clockOut($employee);

        return back()->with('success', "Absen pulang {$employee->full_name} berhasil.");
    }

    public function myClockIn(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;

        abort_if($employee === null, 403, 'Akun Anda belum ditautkan ke data karyawan.');
        abort_unless($employee->is_active, 403, 'Karyawan Anda sudah nonaktif. Hubungi admin.');

        $this->attendanceService->clockIn($employee);

        return back()->with('success', "Absen masuk {$employee->full_name} berhasil.");
    }

    public function myClockOut(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;

        abort_if($employee === null, 403, 'Akun Anda belum ditautkan ke data karyawan.');
        abort_unless($employee->is_active, 403, 'Karyawan Anda sudah nonaktif. Hubungi admin.');

        $this->attendanceService->clockOut($employee);

        return back()->with('success', "Absen pulang {$employee->full_name} berhasil.");
    }
}
