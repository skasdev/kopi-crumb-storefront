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
    Schema::create('store_settings', function (Blueprint $table) {
        $table->id();
        $table->string('shop_name')->default('Kopi & Crumb');
        $table->string('tagline')->default('Freshly Brewed & Baked Daily in SS2, Petaling Jaya');
        $table->string('hours')->default('Daily • 8:00 AM – 10:00 PM');
        $table->boolean('is_open')->default(true);
        $table->string('whatsapp')->default('60162936779');
        $table->string('address')->default('No. 42, Jalan SS 2/66, 47300 Petaling Jaya, Selangor');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
