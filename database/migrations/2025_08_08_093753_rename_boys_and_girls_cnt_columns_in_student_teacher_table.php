<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('new_osdms_mbs_school_inspection_student_teacher', function (Blueprint $table) {
            // PostgreSQL column rename
            $table->renameColumn('boys_cnt', 'male_cnt');
            $table->renameColumn('girl_cnt', 'female_cnt');
        });
    }

    public function down(): void
    {
        Schema::table('new_osdms_mbs_school_inspection_student_teacher', function (Blueprint $table) {
            // Rollback to original column names
            $table->renameColumn('male_cnt', 'boys_cnt');
            $table->renameColumn('female_cnt', 'girl_cnt');
        });
    }
};
