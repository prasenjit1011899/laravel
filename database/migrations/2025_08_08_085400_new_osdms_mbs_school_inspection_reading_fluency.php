<?php 

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create ENUM type in PostgreSQL
        DB::statement("CREATE TYPE reading_fluency_type AS ENUM ('reading_words', 'reading_number')");

        Schema::create('new_osdms_mbs_school_inspection_reading_fluency', function (Blueprint $table) {
            $table->id(); // Auto-increment primary key
            $table->unsignedBigInteger('inspection_id');
            $table->enum('type', ['reading_words', 'reading_number'])->default('reading_words');
            $table->smallInteger('boys_marks')->default(0);

            $table->foreign('inspection_id', 'reading_fluency_inspection_id')
                  ->references('inspection_id')
                  ->on('new_osdms_mbs_school_inspection')
                  ->onUpdate('no action')
                  ->onDelete('no action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('new_osdms_mbs_school_inspection_reading_fluency');
        DB::statement('DROP TYPE IF EXISTS reading_fluency_type');
    }
};
