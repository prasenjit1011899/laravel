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
        Schema::create('new_osdms_mbs_school_inspection_module_option_selected', function (Blueprint $table) {
            // id: int AUTO_INCREMENT → bigserial
            $table->bigIncrements('id');

            // option_id: tinyint(4) → smallint
            $table->smallInteger('option_id');

            // inspection_id: int(11) → integer
            $table->integer('inspection_id');

            // Indexes
            $table->index('option_id', 'option_id_idx');
            $table->index('inspection_id', 'option_inspection_id_idx');

            // Foreign keys
            $table->foreign('option_id', 'option_id_fk')
                ->references('id')
                ->on('new_osdms_mbs_school_inspection_module_option')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->foreign('inspection_id', 'option_inspection_id_fk')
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
        Schema::dropIfExists('new_osdms_mbs_school_inspection_module_option_selected');
    }
};
