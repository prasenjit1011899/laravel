<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // First create ENUM types for PostgreSQL
        if (DB::getDriverName() === 'pgsql') {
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
        }

        Schema::create('new_osdms_mbs_config', function (Blueprint $table) {
            $table->id(); // Auto-increment PK in PostgreSQL/MySQL

            // Use raw types for PostgreSQL enums
            if (DB::getDriverName() === 'pgsql') {
                $table->enum('project', [])->useCurrent(); // Placeholder
                $table->enum('module', []);
            } else {
                $table->enum('project', ['mparidarshan']);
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
                ]);
            }

            $table->smallInteger('order_by')->default(0);
            $table->string('data', 255);
            $table->timestamp('deleted_at')->nullable();

            $table->timestamps(0); // created_at & updated_at if needed
        });

        // Fix PostgreSQL enum column type
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE new_osdms_mbs_config ALTER COLUMN project TYPE project_enum USING project::project_enum");
            DB::statement("ALTER TABLE new_osdms_mbs_config ALTER COLUMN module TYPE module_enum USING module::module_enum");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('new_osdms_mbs_config');

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("DROP TYPE IF EXISTS project_enum");
            DB::statement("DROP TYPE IF EXISTS module_enum");
        }
    }
};
