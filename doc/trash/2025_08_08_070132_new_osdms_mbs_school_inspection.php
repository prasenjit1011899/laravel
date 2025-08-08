<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create ENUM type in PostgreSQL if needed
        // Your table doesn't have ENUMs, so no type creation here.

        Schema::create('new_osdms_mbs_school_inspection', function (Blueprint $table) {
            // Auto-increment in MySQL / Identity in PostgreSQL
            $table->id('inspection_id');

            $table->integer('school_code_fk')->nullable(false);
            $table->smallInteger('frm_step')->default(1); // 1: Initial Frm, 2: Image Upload
            $table->smallInteger('ptm')->nullable(false);
            $table->smallInteger('smc')->nullable(false);
            $table->smallInteger('shishu_sansad')->nullable(false);
            $table->smallInteger('student_library')->nullable(false);
            $table->smallInteger('medium_id')->nullable(false);
            $table->smallInteger('class_id')->nullable(false);
            $table->smallInteger('section_id')->nullable(false);
            $table->smallInteger('subject_id')->nullable(false);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            // Index example: if you want to speed up school_code_fk queries
            $table->index('school_code_fk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('new_osdms_mbs_school_inspection');
    }
};
