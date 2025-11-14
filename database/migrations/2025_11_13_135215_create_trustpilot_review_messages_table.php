<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trustpilot_review_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trustpilot_review_id')
                ->constrained('trustpilot_reviews')
                ->cascadeOnDelete();

            $table->string('username')->nullable();
            $table->string('avatar')->nullable();
            $table->timestamp('message_date')->nullable();
            $table->text('text');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trustpilot_review_messages');
    }
};
