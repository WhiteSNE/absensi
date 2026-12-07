<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_create_site(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.sites.store'), [
                'code' => 'SITE-NEW-01',
                'name' => 'Site Baru',
                'address' => 'Jl. Baru No. 1',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('sites', ['code' => 'SITE-NEW-01', 'name' => 'Site Baru']);
    }

    public function test_admin_can_update_site_code(): void
    {
        $site = Site::create(['code' => 'SITE-OLD-01', 'name' => 'Site Lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.sites.update', $site), [
                'code' => 'SITE-EDIT-01',
                'name' => 'Site Diubah',
            ])
            ->assertRedirect(route('admin.sites'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('sites', [
            'id' => $site->id,
            'code' => 'SITE-EDIT-01',
            'name' => 'Site Diubah',
        ]);
    }

    public function test_admin_can_delete_unused_site(): void
    {
        $site = Site::create(['code' => 'SITE-DEL-01', 'name' => 'Site Hapus']);

        $this->actingAs($this->admin())
            ->delete(route('admin.sites.destroy', $site))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('sites', ['id' => $site->id]);
    }

    public function test_site_with_employees_cannot_be_deleted(): void
    {
        $site = Site::create(['code' => 'SITE-USED-01', 'name' => 'Site Dipakai']);
        Employee::create([
            'employee_code' => 'OS-TEST-001',
            'full_name' => 'Karyawan Test',
            'site_id' => $site->id,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.sites.destroy', $site))
            ->assertSessionHasErrors('site');

        $this->assertDatabaseHas('sites', ['id' => $site->id]);
    }

    public function test_non_admin_cannot_manage_sites(): void
    {
        $user = User::factory()->create();
        $site = Site::create(['code' => 'SITE-NA-01', 'name' => 'Site']);

        $this->actingAs($user)->get(route('admin.sites'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.sites.store'), [])->assertForbidden();
        $this->actingAs($user)->get(route('admin.sites.edit', $site))->assertForbidden();
        $this->actingAs($user)->put(route('admin.sites.update', $site), [])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.sites.destroy', $site))->assertForbidden();
    }

    public function test_site_list_is_paginated(): void
    {
        foreach (range(1, 11) as $i) {
            Site::create(['code' => "SITE-PAGE-$i", 'name' => "Site $i"]);
        }

        $this->actingAs($this->admin())
            ->get(route('admin.sites'))
            ->assertOk()
            ->assertViewHas('sites', fn ($sites) => $sites->count() === 10 && $sites->total() === 11);
    }

    public function test_admin_site_views_are_rendered(): void
    {
        $admin = $this->admin();
        $site = Site::create(['code' => 'SITE-VIEW-01', 'name' => 'Site View']);

        $this->actingAs($admin)
            ->get(route('admin.sites'))
            ->assertOk()
            ->assertSee('Tambah Site')
            ->assertSee('SITE-VIEW-01');

        $this->actingAs($admin)
            ->get(route('admin.sites.edit', $site))
            ->assertOk()
            ->assertSee('Edit Site')
            ->assertSee('SITE-VIEW-01');
    }
}
