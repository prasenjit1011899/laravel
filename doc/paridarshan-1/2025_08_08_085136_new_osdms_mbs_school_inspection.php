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
        Schema::create('new_osdms_mbs_school_inspection', function (Blueprint $table) {
            $table->bigIncrements('inspection_id'); // Auto-increment primary key

            $table->integer('school_code_fk');
            $table->smallInteger('frm_step')
                ->default(1)
                ->comment('1:Intial Frm, 2:Image Upload');

            $table->smallInteger('ptm');
            $table->smallInteger('smc');
            $table->smallInteger('shishu_sansad');
            $table->smallInteger('student_library');
            $table->smallInteger('medium_id');
            $table->smallInteger('class_id');
            $table->smallInteger('section_id');
            $table->smallInteger('subject_id');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('new_osdms_mbs_school_inspection');
    }
};
