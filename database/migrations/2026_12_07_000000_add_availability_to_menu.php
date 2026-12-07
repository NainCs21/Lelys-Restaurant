<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dish_location', function (Blueprint $table) {
            $table->boolean('is_available')->default(true);
        });

        Schema::create('menu_category_location', function (Blueprint $table) {
            $table->foreignId('menu_category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_available')->default(true);
            $table->primary(['menu_category_id', 'location_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_category_location');

        Schema::table('dish_location', function (Blueprint $table) {
            $table->dropColumn('is_available');
        });
    }
};