<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contests', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->string('sponsor_name', 120);
            $table->string('sponsor_url', 500)->nullable();
            $table->string('prize', 255);
            $table->text('description')->nullable();
            $table->string('image_path', 255)->nullable();
            $table->unsignedInteger('max_entries')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable()->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedBigInteger('winner_entry_id')->nullable();
            $table->timestamp('drawn_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contest_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contest_id')->constrained()->cascadeOnDelete();
            $table->string('participant_name', 120);
            $table->string('email', 254);
            $table->string('phone', 30)->nullable();
            $table->string('facebook_handle', 120)->nullable();
            $table->string('ticket_code', 16);
            $table->timestamps();

            $table->unique(['contest_id', 'email']);
            $table->unique(['contest_id', 'ticket_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contest_entries');
        Schema::dropIfExists('contests');
    }
};
