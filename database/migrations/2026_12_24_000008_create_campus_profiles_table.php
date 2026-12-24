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
        Schema::create('campus_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title');
            $table->text('hero_text');
            $table->string('head_name');
            $table->string('head_photo_path')->nullable();
            $table->text('welcome');
            $table->text('vision');
            $table->text('mission');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campus_profiles');
    }
};
