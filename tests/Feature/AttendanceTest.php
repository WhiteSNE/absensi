<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private function employee(string $code = 'OS-TEST-001', string $name = 'Karyawan Test'): Employee
    {
        $site = Site::firstOrCreate(
            ['code' => 'SITE-TEST-01'],
            ['name' => 'Site Test', 'address' => 'Jl. Test'],
        );

        return Employee::create([
            'employee_code' => $code,
            'full_name' => $name,
            'site_id' => $site->id,
            'is_active' => true,
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function employeeUser(Employee $employee): User
    {
        return User::factory()->create(['employee_id' => $employee->id, 'is_admin' => false]);
    }

    public function test_admin_clock_in_creates_attendance_with_server_time(): void
    {
        $employee = $this->employee();

        $this->actingAs($this->admin())
            ->post(route('attendance.clock-in'), ['employee_id' => $employee->id])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $attendance = Attendance::firstOrFail();

        $this->assertSame($employee->id, $attendance->employee_id);
        $this->assertSame(Carbon::now()->toDateString(), $attendance->attendance_date->toDateString());
        $this->assertNotNull($attendance->clock_in_at);
        $this->assertNull($attendance->clock_out_at);
    }

    public function test_clock_in_twice_on_same_day_is_rejected(): void
    {
        $employee = $this->employee();
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('attendance.clock-in'), ['employee_id' => $employee->id]);
        $this->actingAs($admin)->post(route('attendance.clock-in'), ['employee_id' => $employee->id])
            ->assertSessionHasErrors('attendance');

        $this->assertSame(1, Attendance::count());
    }

    public function test_clock_out_without_clock_in_is_rejected(): void
    {
        $employee = $this->employee();

        $this->actingAs($this->admin())
            ->post(route('attendance.clock-out'), ['employee_id' => $employee->id])
            ->assertSessionHasErrors('attendance');

        $this->assertSame(0, Attendance::count());
    }

    public function test_clock_out_sets_clock_out_time(): void
    {
        $employee = $this->employee();
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('attendance.clock-in'), ['employee_id' => $employee->id]);
        $this->actingAs($admin)->post(route('attendance.clock-out'), ['employee_id' => $employee->id])
            ->assertSessionHasNoErrors();

        $this->assertNotNull(Attendance::firstOrFail()->clock_out_at);
    }

    public function test_clock_out_twice_is_rejected(): void
    {
        $employee = $this->employee();
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('attendance.clock-in'), ['employee_id' => $employee->id]);
        $this->actingAs($admin)->post(route('attendance.clock-out'), ['employee_id' => $employee->id]);
        $this->actingAs($admin)->post(route('attendance.clock-out'), ['employee_id' => $employee->id])
            ->assertSessionHasErrors('attendance');
    }

    public function test_admin_index_filters_by_date_and_site(): void
    {
        $employee = $this->employee();
        $other = Site::create(['code' => 'SITE-TEST-02', 'name' => 'Site Lain']);

        Attendance::create([
            'employee_id' => $employee->id,
            'site_id' => $employee->site_id,
            'attendance_date' => '2026-12-07',
            'clock_in_at' => '2026-12-07 08:00:00',
        ]);
        Attendance::create([
            'employee_id' => $employee->id,
            'site_id' => $other->id,
            'attendance_date' => '2026-12-08',
            'clock_in_at' => '2026-12-08 08:00:00',
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.attendance', ['date' => '2026-12-07', 'site_id' => $employee->site_id]))
            ->assertOk()
            ->assertSee('2026-12-07')
            ->assertDontSee('2026-12-08');
    }

    public function test_user_can_clock_in_and_out_for_themselves(): void
    {
        $employee = $this->employee();
        $user = $this->employeeUser($employee);

        $this->actingAs($user)
            ->post(route('attendance.me.clock-in'))
            ->assertSessionHasNoErrors();

        $attendance = Attendance::firstOrFail();
        $this->assertSame($employee->id, $attendance->employee_id);

        $this->actingAs($user)
            ->post(route('attendance.me.clock-out'))
            ->assertSessionHasNoErrors();

        $this->assertNotNull($attendance->fresh()->clock_out_at);
    }

    public function test_user_only_sees_their_own_history(): void
    {
        $employee = $this->employee();
        $user = $this->employeeUser($employee);
        $other = $this->employee('OS-TEST-002', 'Karyawan Lain');

        Attendance::create([
            'employee_id' => $employee->id,
            'site_id' => $employee->site_id,
            'attendance_date' => '2026-12-07',
            'clock_in_at' => '2026-12-07 08:00:00',
        ]);
        Attendance::create([
            'employee_id' => $other->id,
            'site_id' => $other->site_id,
            'attendance_date' => '2026-12-08',
            'clock_in_at' => '2026-12-08 08:00:00',
        ]);

        $this->actingAs($user)
            ->get(route('attendance.me'))
            ->assertOk()
            ->assertSee($employee->full_name)
            ->assertSee('07/12/2026')
            ->assertDontSee('08/12/2026');
    }

    public function test_user_can_login_with_employee_code(): void
    {
        $employee = $this->employee();
        $user = $this->employeeUser($employee);

        $this->post(route('login.store'), [
            'email' => $employee->employee_code,
            'password' => 'password',
        ])->assertRedirect(route('attendance.me'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_is_redirected_to_admin_panel_after_login(): void
    {
        $admin = $this->admin();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.attendance'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_attendance_history_is_paginated(): void
    {
        $admin = $this->admin();

        for ($i = 1; $i <= 11; $i++) {
            $employee = $this->employee("OS-PAGE-$i", "Karyawan $i");

            Attendance::create([
                'employee_id' => $employee->id,
                'site_id' => $employee->site_id,
                'attendance_date' => Carbon::now()->toDateString(),
                'clock_in_at' => Carbon::now(),
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.attendance'))
            ->assertOk()
            ->assertViewHas('attendances', fn ($attendances) => $attendances->count() === 10 && $attendances->total() === 11);
    }

    public function test_admin_nav_uses_dropdown_menus(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.attendance'))
            ->assertOk()
            ->assertSeeInOrder(['Absensi', 'Data Master', 'Site', 'Karyawan', 'Pengguna', 'Manajemen User'])
            ->assertSee('<details', false)
            ->assertSee('<summary', false)
            ->assertSee('name="admin-nav"', false);
    }

    public function test_night_shift_can_clock_out_after_midnight(): void
    {
        $employee = $this->employee();
        $admin = $this->admin();

        $this->travelTo(Carbon::parse('2026-12-08 23:50:00'));
        $this->actingAs($admin)
            ->post(route('attendance.clock-in'), ['employee_id' => $employee->id])
            ->assertSessionHasNoErrors();

        $attendance = Attendance::firstOrFail();

        $this->travelTo(Carbon::parse('2026-12-09 00:05:00'));
        $this->actingAs($admin)
            ->post(route('attendance.clock-out'), ['employee_id' => $employee->id])
            ->assertSessionHasNoErrors();

        $attendance->refresh();

        $this->assertSame('2026-12-09 00:05:00', $attendance->clock_out_at->toDateTimeString());
        $this->assertSame(1, Attendance::count());
    }

    public function test_inactive_employee_cannot_login_or_clock_in_from_me_page(): void
    {
        $employee = $this->employee();
        $user = $this->employeeUser($employee);

        $employee->update(['is_active' => false]);

        $this->post(route('login.store'), [
            'email' => $employee->employee_code,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($user)
            ->post(route('attendance.me.clock-in'))
            ->assertForbidden();

        $this->assertSame(0, Attendance::count());
    }

    public function test_invalid_date_filter_returns_error_instead_of_crashing(): void
    {
        $admin = $this->admin();
        $user = $this->employeeUser($this->employee());

        $this->actingAs($admin)
            ->get(route('admin.attendance', ['date' => 'abc']))
            ->assertSessionHasErrors('date');

        $this->actingAs($user)
            ->get(route('attendance.me', ['date' => 'abc']))
            ->assertSessionHasErrors('date');
    }

    public function test_non_admin_cannot_access_admin_page(): void
    {
        $user = $this->employeeUser($this->employee());

        $this->actingAs($user)->get(route('admin.attendance'))->assertForbidden();
    }

    public function test_public_can_clock_in_by_employee_code(): void
    {
        $employee = $this->employee();

        $this->post(route('attendance.public.clock-in'), ['identifier' => $employee->employee_code])
            ->assertRedirect(route('home', ['identifier' => $employee->employee_code]))
            ->assertSessionHasNoErrors();

        $this->assertSame($employee->id, Attendance::firstOrFail()->employee_id);
    }

    public function test_public_can_clock_in_by_full_name_case_insensitive(): void
    {
        $employee = $this->employee();

        $this->post(route('attendance.public.clock-in'), ['identifier' => mb_strtolower($employee->full_name)])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Attendance::count());
    }

    public function test_public_unknown_identifier_is_rejected(): void
    {
        $this->post(route('attendance.public.clock-in'), ['identifier' => 'Tidak Ada'])
            ->assertSessionHasErrors('identifier');

        $this->assertSame(0, Attendance::count());
    }

    public function test_public_double_clock_in_is_rejected(): void
    {
        $employee = $this->employee();

        $this->post(route('attendance.public.clock-in'), ['identifier' => $employee->employee_code]);
        $this->post(route('attendance.public.clock-in'), ['identifier' => $employee->employee_code])
            ->assertSessionHasErrors('attendance');

        $this->assertSame(1, Attendance::count());
    }

    public function test_public_page_shows_history_for_typed_employee(): void
    {
        $employee = $this->employee();

        Attendance::create([
            'employee_id' => $employee->id,
            'site_id' => $employee->site_id,
            'attendance_date' => '2026-12-07',
            'clock_in_at' => '2026-12-07 08:00:00',
        ]);

        $this->get(route('home', ['identifier' => $employee->employee_code]))
            ->assertOk()
            ->assertSee($employee->full_name)
            ->assertSee('07/12/2026');
    }
}
