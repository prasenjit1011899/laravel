<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create PostgreSQL ENUM type
        DB::statement("CREATE TYPE student_teacher_type_enum AS ENUM (
            'student_enrolled',
            'student_cwsn',
            'student_present',
            'student_absent_last15day',
            'teacher_listed',
            'teacher_present'
        )");

        Schema::create('new_osdms_mbs_school_inspection_student_teacher', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('inspection_id');

            // Use ENUM type from PostgreSQL
            $table->enum('type', [
                'student_enrolled',
                'student_cwsn',
                'student_present',
                'student_absent_last15day',
                'teacher_listed',
                'teacher_present'
            ])->comment('Type of record');

            $table->smallInteger('boys_cnt')->default(0);
            $table->smallInteger('girl_cnt')->default(0);
            $table->smallInteger('transgender_cnt')->default(0);

            $table->timestamps();

            $table->foreign('inspection_id', 'fk_inspection_id')
                  ->references('inspection_id')
                  ->on('new_osdms_mbs_school_inspection')
                  ->onDelete('no action')
                  ->onUpdate('no action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('new_osdms_mbs_school_inspection_student_teacher');
        DB::statement('DROP TYPE IF EXISTS student_teacher_type_enum');
    }
};
