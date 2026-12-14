<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homepage_sections', function (Blueprint $table) {
            $table->string('grid_type', 20)->default('standard')->after('slug');
        });

        Schema::create('section_banners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homepage_section_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120);
            $table->string('image_path', 255);
            $table->string('target_url', 500)->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_banners');

        Schema::table('homepage_sections', function (Blueprint $table) {
            $table->dropColumn('grid_type');
        });
    }
};
