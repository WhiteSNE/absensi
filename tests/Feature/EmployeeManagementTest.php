<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function site(string $code = 'SITE-TEST-01', string $name = 'Site Test'): Site
    {
        return Site::firstOrCreate(['code' => $code], ['name' => $name]);
    }

    public function test_admin_can_create_employee(): void
    {
        $site = $this->site();

        $this->actingAs($this->admin())
            ->post(route('admin.employees.store'), [
                'employee_code' => 'OS-2026-006',
                'full_name' => 'Karyawan Baru',
                'site_id' => $site->id,
                'is_active' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('employees', [
            'employee_code' => 'OS-2026-006',
            'full_name' => 'Karyawan Baru',
            'site_id' => $site->id,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_employee_and_move_site(): void
    {
        $oldSite = $this->site('SITE-OLD-01', 'Site Lama');
        $newSite = $this->site('SITE-NEW-01', 'Site Baru');
        $employee = Employee::create([
            'employee_code' => 'OS-OLD-001',
            'full_name' => 'Nama Lama',
            'site_id' => $oldSite->id,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.employees.update', $employee), [
                'employee_code' => 'OS-EDIT-001',
                'full_name' => 'Nama Baru',
                'site_id' => $newSite->id,
            ])
            ->assertRedirect(route('admin.employees'))
            ->assertSessionHasNoErrors();

        $employee->refresh();

        $this->assertSame('OS-EDIT-001', $employee->employee_code);
        $this->assertSame('Nama Baru', $employee->full_name);
        $this->assertSame($newSite->id, $employee->site_id);
        $this->assertFalse($employee->is_active);
    }

    public function test_admin_can_delete_employee_without_attendance(): void
    {
        $employee = Employee::create([
            'employee_code' => 'OS-DEL-001',
            'full_name' => 'Karyawan Hapus',
            'site_id' => $this->site()->id,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.employees.destroy', $employee))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }

    public function test_employee_with_attendance_cannot_be_deleted(): void
    {
        $employee = Employee::create([
            'employee_code' => 'OS-USED-001',
            'full_name' => 'Karyawan Absen',
            'site_id' => $this->site()->id,
            'is_active' => true,
        ]);

        Attendance::create([
            'employee_id' => $employee->id,
            'site_id' => $employee->site_id,
            'attendance_date' => Carbon::now()->toDateString(),
            'clock_in_at' => Carbon::now(),
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.employees.destroy', $employee))
            ->assertSessionHasErrors('employee');

        $this->assertDatabaseHas('employees', ['id' => $employee->id]);
    }

    public function test_non_admin_cannot_manage_employees(): void
    {
        $user = User::factory()->create();
        $employee = Employee::create([
            'employee_code' => 'OS-NA-001',
            'full_name' => 'Karyawan',
            'site_id' => $this->site()->id,
            'is_active' => true,
        ]);

        $this->actingAs($user)->get(route('admin.employees'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.employees.store'), [])->assertForbidden();
        $this->actingAs($user)->get(route('admin.employees.edit', $employee))->assertForbidden();
        $this->actingAs($user)->put(route('admin.employees.update', $employee), [])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.employees.destroy', $employee))->assertForbidden();
    }

    public function test_employee_list_is_paginated(): void
    {
        $site = $this->site();

        foreach (range(1, 11) as $i) {
            Employee::create([
                'employee_code' => "OS-PAGE-$i",
                'full_name' => "Karyawan $i",
                'site_id' => $site->id,
                'is_active' => true,
            ]);
        }

        $this->actingAs($this->admin())
            ->get(route('admin.employees'))
            ->assertOk()
            ->assertViewHas('employees', fn ($employees) => $employees->count() === 10 && $employees->total() === 11);
    }

    public function test_admin_employee_views_are_rendered(): void
    {
        $admin = $this->admin();
        $employee = Employee::create([
            'employee_code' => 'OS-VIEW-001',
            'full_name' => 'Karyawan View',
            'site_id' => $this->site()->id,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.employees'))
            ->assertOk()
            ->assertSee('Tambah Karyawan')
            ->assertSee('OS-VIEW-001');

        $this->actingAs($admin)
            ->get(route('admin.employees.edit', $employee))
            ->assertOk()
            ->assertSee('Edit Karyawan')
            ->assertSee('OS-VIEW-001');
    }
}
