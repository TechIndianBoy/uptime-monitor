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
        Schema::create('website_checks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('website_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('status', ['up', 'down']);

            $table->unsignedSmallInteger('response_code')
                ->nullable();

            $table->unsignedInteger('response_time_ms')
                ->nullable();

            $table->text('error_message')
                ->nullable();

            $table->timestamp('checked_at');

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();

            // Indexes
            $table->index('website_id');
            $table->index('status');
            $table->index('checked_at');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_checks');
    }
};
