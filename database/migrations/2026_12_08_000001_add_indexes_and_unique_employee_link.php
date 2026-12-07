<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu karyawan hanya boleh tertaut ke satu akun, juga saat dua admin menyimpan bersamaan.
        Schema::table('users', function (Blueprint $table) {
            $table->unique('employee_id');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->index('attendance_date');
        });

        // Pencarian nama di halaman publik memakai lower(full_name).
        DB::statement('CREATE INDEX employees_full_name_lower_index ON employees (lower(full_name))');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX employees_full_name_lower_index');

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['attendance_date']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['employee_id']);
        });
    }
};
