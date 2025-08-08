<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('new_osdms_mbs_school_inspection_class', function (Blueprint $table) {
            $table->bigIncrements('id'); // Auto-increment primary key in PostgreSQL

            $table->integer('inspection_id'); // FK to new_osdms_mbs_school_inspection
            $table->integer('medium_id');
            $table->integer('class_id');
            $table->integer('section_id');
            $table->integer('language_id');
            $table->integer('subject_id')->nullable();

            $table->boolean('multiple_class')->default(false); // tinyint(1) → boolean
            $table->smallInteger('teacher_teaching');
            $table->boolean('create_lesson_plan')->default(false);
            $table->smallInteger('tlm_appropriately')->default(0);
            $table->boolean('time_table')->default(false);
            $table->smallInteger('classroom_labels');

            // Index
            $table->index('inspection_id', 'class_inspection_id');

            // Foreign key constraint
            $table->foreign('inspection_id', 'class_inspection_id')
                ->references('inspection_id')
                ->on('new_osdms_mbs_school_inspection')
                ->onDelete('no action')
                ->onUpdate('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('new_osdms_mbs_school_inspection_class');
    }
};
