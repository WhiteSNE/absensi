<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function employee(string $code = 'OS-TEST-001'): Employee
    {
        $site = Site::firstOrCreate(
            ['code' => 'SITE-TEST-01'],
            ['name' => 'Site Test', 'address' => 'Jl. Test'],
        );

        return Employee::create([
            'employee_code' => $code,
            'full_name' => 'Karyawan Test',
            'site_id' => $site->id,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_create_user_linked_to_employee(): void
    {
        $employee = $this->employee();

        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'employee_id' => $employee->id,
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'budi@example.com')->firstOrFail();

        $this->assertSame($employee->id, $user->employee_id);
        $this->assertFalse($user->is_admin);
    }

    public function test_admin_can_create_admin_account_without_employee(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), [
                'name' => 'Admin Baru',
                'email' => 'admin2@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'is_admin' => '1',
            ])
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'admin2@example.com')->firstOrFail();

        $this->assertTrue($user->is_admin);
        $this->assertNull($user->employee_id);
    }

    public function test_employee_can_only_be_linked_to_one_account_at_database_level(): void
    {
        $employee = $this->employee();

        User::factory()->create(['employee_id' => $employee->id]);

        $this->expectException(QueryException::class);

        User::factory()->create(['employee_id' => $employee->id]);
    }

    public function test_employee_cannot_be_linked_to_two_accounts(): void
    {
        $employee = $this->employee();
        $admin = $this->admin();

        User::factory()->create(['employee_id' => $employee->id]);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Akun Kedua',
                'email' => 'kedua@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'employee_id' => $employee->id,
            ])
            ->assertSessionHasErrors('employee_id');
    }

    public function test_non_admin_cannot_manage_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.users'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.users.store'), [])->assertForbidden();
        $this->actingAs($user)->get(route('admin.users.edit', $user))->assertForbidden();
        $this->actingAs($user)->put(route('admin.users.update', $user), [])->assertForbidden();
    }

    public function test_admin_can_update_user_and_keep_password_when_blank(): void
    {
        $employee = $this->employee();
        $user = User::factory()->create();
        $this->actingAs($this->admin())
            ->put(route('admin.users.update', $user), [
                'name' => 'Nama Baru',
                'email' => 'baru@example.com',
                'employee_id' => $employee->id,
                'is_admin' => '1',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHasNoErrors();

        $user->refresh();

        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.com', $user->email);
        $this->assertSame($employee->id, $user->employee_id);
        $this->assertTrue($user->is_admin);
        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_admin_can_change_user_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'email' => $user->email,
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_employee_cannot_be_linked_to_another_account_on_update(): void
    {
        $employee = $this->employee();
        User::factory()->create(['employee_id' => $employee->id]);
        $user = User::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'email' => $user->email,
                'employee_id' => $employee->id,
            ])
            ->assertSessionHasErrors('employee_id');
    }

    public function test_admin_cannot_demote_self(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue($admin->fresh()->is_admin);
    }

    public function test_admin_user_list_is_paginated(): void
    {
        $admin = $this->admin();
        User::factory()->count(11)->create();

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->count() === 10 && $users->total() === 12);
    }

    public function test_admin_user_page_is_accessible(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('Tambah Akun Pengguna');
    }

    public function test_admin_user_edit_view_is_rendered(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('Edit Akun Pengguna')
            ->assertSee($user->email);
    }
}
