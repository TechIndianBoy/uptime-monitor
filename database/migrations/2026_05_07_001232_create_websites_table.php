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
        Schema::create('websites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('url');

            $table->boolean('is_active')
                ->default(true);

            $table->enum('last_status', ['up', 'down'])
                ->nullable();

            $table->timestamp('last_checked_at')
                ->nullable();

            $table->unsignedSmallInteger('last_response_code')
                ->nullable();

            $table->unsignedInteger('last_response_time_ms')
                ->nullable();

            $table->text('last_error')
                ->nullable();

            $table->timestamps();

            // Indexes
            $table->index('client_id');
            $table->index('is_active');
            $table->index('last_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('websites');
    }
};
