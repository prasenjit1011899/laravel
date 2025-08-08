<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create PostgreSQL ENUM types first
        DB::statement("CREATE TYPE project_enum AS ENUM ('mparidarshan')");
        DB::statement("CREATE TYPE module_enum AS ENUM (
            'ptmsmc_master',
            'ptmsmc_frequency',
            'shishu_sansad_master',
            'library_books',
            'tlm_master',
            'classroom_label',
            'learning_outcome',
            'teaching_work_pertimetable',
            'reading_fluency'
        )");

        Schema::create('new_osdms_mbs_school_inspection_module', function (Blueprint $table) {
            $table->smallIncrements('id'); // tinyint auto increment → smallserial

            $table->enum('project', ['mparidarshan'])
                  ->default('mparidarshan');

            $table->enum('module', [
                'ptmsmc_master',
                'ptmsmc_frequency',
                'shishu_sansad_master',
                'library_books',
                'tlm_master',
                'classroom_label',
                'learning_outcome',
                'teaching_work_pertimetable',
                'reading_fluency'
            ])->nullable();

            $table->smallInteger('order_by')->default(99);
            $table->string('data', 255)->nullable();
            $table->string('title', 255)->nullable();
            $table->text('details')->nullable();
            $table->text('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('new_osdms_mbs_school_inspection_module');

        // Drop ENUM types
        DB::statement("DROP TYPE IF EXISTS project_enum");
        DB::statement("DROP TYPE IF EXISTS module_enum");
    }
};
