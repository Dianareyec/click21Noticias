<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('section_banners', function (Blueprint $table) {
            $table->unsignedBigInteger('homepage_section_id')->nullable()->change();
            $table->string('placement', 20)->default('section_grid')->index()->after('homepage_section_id');
        });
    }

    public function down(): void
    {
        Schema::table('section_banners', function (Blueprint $table) {
            $table->dropColumn('placement');
        });
    }
};
