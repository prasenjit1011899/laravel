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
            $table->bigIncrements('id'); // int(11) in MySQL → bigIncrements for PK
            $table->unsignedBigInteger('inspection_id');
            $table->unsignedBigInteger('medium_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('section_id');
            $table->unsignedBigInteger('language_id');
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->boolean('multiple_class')->default(false);
            $table->smallInteger('teacher_teaching');
            $table->boolean('create_lesson_plan')->default(false);
            $table->smallInteger('tlm_appropriately')->default(0);
            $table->boolean('time_table')->default(false);
            $table->smallInteger('classroom_labels');

            // Index
            $table->index('inspection_id', 'class_inspection_id');

            // Foreign key
            $table->foreign('inspection_id', 'fk_class_inspection_id')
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
