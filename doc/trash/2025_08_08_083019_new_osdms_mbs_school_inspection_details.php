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
        Schema::create('new_osdms_mbs_school_inspection_details', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->integer('inspection_id');
            $table->tinyInteger('ptm_frequency')->nullable();
            $table->tinyInteger('smc_frequency')->nullable();
            $table->string('other_subject', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('new_osdms_mbs_school_inspection_details');
    }
};
