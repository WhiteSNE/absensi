<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        return view('admin.employees.index', [
            'employees' => Employee::with('site')
                ->withCount('attendances')
                ->orderBy('full_name')
                ->paginate(10)
                ->withQueryString(),
            'sites' => Site::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $validated['is_active'] = $request->boolean('is_active');

        Employee::create($validated);

        return back()->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Employee $employee): View
    {
        return view('admin.employees.edit', [
            'employee' => $employee->loadMissing('site'),
            'sites' => Site::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate($this->rules($employee));

        $validated['is_active'] = $request->boolean('is_active');

        $employee->update($validated);

        return redirect()->route('admin.employees')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        // Cek dan hapus dalam satu statement agar absensi yang masuk bersamaan tidak ter-cascade.
        $deleted = Employee::whereKey($employee->getKey())
            ->whereDoesntHave('attendances')
            ->delete();

        if ($deleted === 0) {
            return back()->withErrors([
                'employee' => "Karyawan {$employee->full_name} tidak bisa dihapus karena punya riwayat absensi. Nonaktifkan saja akunnya.",
            ]);
        }

        return back()->with('success', 'Karyawan berhasil dihapus.');
    }

    /** @return array<string, array<int, mixed>> */
    private function rules(?Employee $employee = null): array
    {
        return [
            'employee_code' => [
                'required', 'string', 'max:30',
                Rule::unique('employees', 'employee_code')->ignore($employee?->id),
            ],
            'full_name' => ['required', 'string', 'max:150'],
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'is_active' => ['boolean'],
        ];
    }
}
