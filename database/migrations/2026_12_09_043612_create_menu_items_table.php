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
    Schema::create('menu_items', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('category'); // Signature Coffee, Local Favorites, Artisan Bakes
        $table->text('description')->nullable();
        $table->decimal('price', 8, 2);
        $table->string('image')->default('images/hero-coffee.jpg');
        $table->boolean('is_featured')->default(false);
        $table->boolean('is_available')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
