<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->boolean('is_reportaje')->default(false)->index()->after('is_featured');
            $table->string('video_source', 20)->nullable()->after('image_alt');
            $table->string('video_url', 500)->nullable()->after('video_source');
            $table->string('video_path', 255)->nullable()->after('video_url');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['is_reportaje', 'video_source', 'video_url', 'video_path']);
        });
    }
};
