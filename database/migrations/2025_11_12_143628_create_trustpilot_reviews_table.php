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
        Schema::create('trustpilot_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trustpilot_source_id')
                ->constrained('trustpilot_sources')
                ->cascadeOnDelete();

            $table->string('avatar')->nullable();
            $table->string('username')->nullable();
            $table->integer('reviews_count')->nullable();
            $table->integer('rating')->nullable();
            $table->string('title')->nullable();
            $table->text('text')->nullable();
            $table->dateTime('review_date')->nullable();
            $table->dateTime('experience_date')->nullable();
            $table->string('country')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trustpilot_reviews');
    }
};
