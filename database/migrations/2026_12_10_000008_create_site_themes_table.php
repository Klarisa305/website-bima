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
        Schema::create('site_themes', function (Blueprint $table) {
            $table->id();
            $table->string('primary_color', 7)->default('#354DB8');
            $table->string('accent_color', 7)->default('#1A1F3A');
            $table->string('background_color', 7)->default('#F4F5FB');
            $table->string('surface_color', 7)->default('#FFFFFF');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_themes');
    }
};
