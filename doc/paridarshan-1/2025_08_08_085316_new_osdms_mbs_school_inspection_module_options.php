<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create ENUM type for PostgreSQL if needed (none here)
        // Tinyint(1) is treated as boolean in Laravel/PostgreSQL if desired

        Schema::create('new_osdms_mbs_school_inspection_module_option', function (Blueprint $table) {
            $table->smallIncrements('id'); // tinyint auto increment → smallIncrements
            $table->unsignedSmallInteger('module_id');
            $table->boolean('multiple')->default(false); // tinyint(1) → boolean
            $table->text('details');

            $table->foreign('module_id')
                  ->references('id')
                  ->on('new_osdms_mbs_school_inspection_module')
                  ->onUpdate('no action')
                  ->onDelete('no action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('new_osdms_mbs_school_inspection_module_option');
    }
};
