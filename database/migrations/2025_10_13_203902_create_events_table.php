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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Ex: "Joshua Cooker Tour - Togo"
            $table->text('description')->nullable(); // Description générale
            $table->string('main_image_path'); // L'affiche principale
            $table->string('organizers')->nullable();
            $table->string('sponsors')->nullable();
            $table->string('status')->default('upcoming'); // 'upcoming', 'past', 'cancelled'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
