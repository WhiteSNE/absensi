<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $jakarta = Site::updateOrCreate(
            ['code' => 'SITE-JKT-01'],
            ['name' => 'Site Jakarta - Gedung A', 'address' => 'Jl. Sudirman No. 1, Jakarta'],
        );

        $surabaya = Site::updateOrCreate(
            ['code' => 'SITE-SBY-02'],
            ['name' => 'Site Surabaya - Gudang B', 'address' => 'Jl. Rungkut Industri No. 2, Surabaya'],
        );

        $employees = [
            ['OS-2026-001', 'Budi Santoso', $jakarta],
            ['OS-2026-002', 'Siti Aminah', $jakarta],
            ['OS-2026-003', 'Andi Wijaya', $jakarta],
            ['OS-2026-004', 'Dewi Lestari', $surabaya],
            ['OS-2026-005', 'Rudi Hartono', $surabaya],
        ];

        foreach ($employees as [$code, $name, $site]) {
            Employee::updateOrCreate(
                ['employee_code' => $code],
                ['full_name' => $name, 'site_id' => $site->id, 'is_active' => true],
            );
        }

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin Absensi', 'password' => 'password', 'is_admin' => true, 'employee_id' => null],
        );

        $firstEmployee = Employee::where('employee_code', 'OS-2026-001')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => $firstEmployee->full_name,
                'password' => 'password',
                'is_admin' => false,
                'employee_id' => $firstEmployee->id,
            ],
        );
    }
}
