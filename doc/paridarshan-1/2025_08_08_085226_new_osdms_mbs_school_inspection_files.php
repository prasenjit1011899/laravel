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
        Schema::create('new_osdms_mbs_school_inspection_files', function (Blueprint $table) {
            $table->bigIncrements('id'); // AUTO_INCREMENT in PostgreSQL

            $table->integer('inspection_id')->nullable();
            $table->string('filename', 255)->nullable();

            // created_at with current timestamp default + on update
            $table->timestamp('created_at')
                ->useCurrent()
                ->useCurrentOnUpdate();

            // Index
            $table->index('inspection_id', 'inspection_id_files');

            // Foreign key constraint
            $table->foreign('inspection_id', 'inspection_id_files')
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
        Schema::dropIfExists('new_osdms_mbs_school_inspection_files');
    }
};
