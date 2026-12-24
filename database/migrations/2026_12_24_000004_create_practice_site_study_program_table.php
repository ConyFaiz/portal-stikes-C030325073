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
        Schema::create('practice_site_study_program', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practice_site_id')->constrained()->cascadeOnDelete();
            $table->foreignId('study_program_id')->constrained()->restrictOnDelete();
            $table->integer('quota');
            $table->timestamps();

            $table->unique(['practice_site_id', 'study_program_id'], 'practice_site_study_program_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('practice_site_study_program');
    }
};
