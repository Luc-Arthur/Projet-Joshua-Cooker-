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
        Schema::create('event_schedules', function (Blueprint $table) {
            $table->id();
            // La ligne qui connecte ce programme à un événement principal
            $table->foreignId('event_id')->constrained()->onDelete('cascade');

            $table->string('title'); // Ex: "Grand Public" ou "Dîner VVIP"
            $table->date('date'); // La date spécifique de cette ligne
            $table->string('location_name'); // Ex: "Espace Tata Park - Attiegou"
            $table->string('price_info')->nullable(); // Ex: "10 000 FCFA"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_schedules');
    }
};
