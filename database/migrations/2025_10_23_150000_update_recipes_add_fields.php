<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->string('category')->nullable()->after('is_featured');
            $table->string('difficulty')->nullable()->after('category');
            $table->unsignedInteger('duration_minutes')->nullable()->after('difficulty');
            $table->text('ingredients')->nullable()->after('duration_minutes');
            $table->text('steps')->nullable()->after('ingredients');
        });
    }

    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropColumn(['category', 'difficulty', 'duration_minutes', 'ingredients', 'steps']);
        });
    }
};

