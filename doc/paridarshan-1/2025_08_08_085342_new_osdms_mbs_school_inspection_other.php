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
        // First, create the ENUM type for PostgreSQL
        DB::statement("CREATE TYPE msg_type_enum AS ENUM ('absent_other_reason', 'other_subject')");

        Schema::create('new_osdms_mbs_school_inspection_others', function (Blueprint $table) {
            // MySQL int(11) AUTO_INCREMENT equivalent in PostgreSQL
            $table->increments('id');

            $table->integer('inspection_id');

            // Use enum type we created
            $table->enum('msg_type', ['absent_other_reason', 'other_subject'])
                  ->default('absent_other_reason');

            $table->integer('msg');

            // Index
            $table->index('inspection_id', 'inspection_id_other');

            // Foreign key constraint
            $table->foreign('inspection_id', 'inspection_id_other')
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
        Schema::dropIfExists('new_osdms_mbs_school_inspection_others');
        DB::statement('DROP TYPE IF EXISTS msg_type_enum');
    }
};
