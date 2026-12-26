<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (! Schema::hasIndex('courses', 'courses_title_index')) {
                $table->index('title', 'courses_title_index');
            }

            if (! Schema::hasIndex('courses', 'courses_created_at_index')) {
                $table->index('created_at', 'courses_created_at_index');
            }
        });

        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasIndex('students', 'students_name_index')) {
                $table->index('name', 'students_name_index');
            }

            if (! Schema::hasIndex('students', 'students_created_at_index')) {
                $table->index('created_at', 'students_created_at_index');
            }

            if (! Schema::hasIndex('students', 'students_course_id_name_index')) {
                $table->index(['course_id', 'name'], 'students_course_id_name_index');
            }
        });

        $driver = DB::connection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE courses ADD CONSTRAINT courses_price_non_negative CHECK (price >= 0)');
            DB::statement('ALTER TABLE courses ADD CONSTRAINT courses_duration_positive CHECK (duration > 0)');
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE courses DROP CHECK courses_price_non_negative');
            DB::statement('ALTER TABLE courses DROP CHECK courses_duration_positive');
        }

        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex('students_course_id_name_index');
            $table->dropIndex('students_created_at_index');
            $table->dropIndex('students_name_index');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex('courses_created_at_index');
            $table->dropIndex('courses_title_index');
        });
    }
};
