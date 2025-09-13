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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->text('products_desc_ar')->nullable();
            $table->text('products_desc_en')->nullable();
            $table->text('about_us_desc_ar')->nullable();
            $table->text('about_us_desc_en')->nullable();
            $table->text('contact_us_desc_ar')->nullable();
            $table->text('contact_us_desc_en')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
