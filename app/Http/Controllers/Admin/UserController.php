<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::with('employee')->orderBy('name')->paginate(10)->withQueryString(),
            'employees' => Employee::with('site')->orderBy('full_name')->get(),
            'linkedEmployeeIds' => User::whereNotNull('employee_id')->pluck('employee_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'employee_id' => ['nullable', 'integer', 'exists:employees,id', 'unique:users,employee_id'],
            'is_admin' => ['boolean'],
        ]);

        User::create([
            ...$validated,
            'is_admin' => $request->boolean('is_admin'),
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user->loadMissing('employee'),
            'employees' => Employee::with('site')->orderBy('full_name')->get(),
            'linkedEmployeeIds' => User::whereNotNull('employee_id')->where('id', '!=', $user->id)->pluck('employee_id'),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'employee_id' => ['nullable', 'integer', 'exists:employees,id', Rule::unique('users', 'employee_id')->ignore($user->id)],
            'is_admin' => ['boolean'],
        ]);

        // Admin tidak boleh menurunkan dirinya sendiri agar tidak terkunci dari panel.
        $validated['is_admin'] = $request->boolean('is_admin') || $request->user()->is($user);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'Akun pengguna berhasil diperbarui.');
    }
}
