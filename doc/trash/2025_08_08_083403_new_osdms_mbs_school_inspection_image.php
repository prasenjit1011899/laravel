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
        Schema::create('new_osdms_mbs_school_inspection_image', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('inspection_id');
            $table->string('image_path', 255);
            $table->string('caption', 255)->nullable();
            $table->timestamps();

            // Uncomment if you want to add a foreign key
            $table->foreign('inspection_id')
                  ->references('id')
                  ->on('new_osdms_mbs_school_inspection')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('new_osdms_mbs_school_inspection_image');
    }
};
