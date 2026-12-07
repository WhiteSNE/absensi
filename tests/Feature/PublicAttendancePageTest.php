<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAttendancePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_attendance_page_is_accessible()
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Absensi Karyawan');
    }
}
