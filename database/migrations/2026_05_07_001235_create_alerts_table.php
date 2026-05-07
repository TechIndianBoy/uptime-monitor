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
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('website_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('type');

            $table->text('message');

            $table->string('sent_to');

            $table->timestamp('sent_at');

            $table->boolean('is_resolved')
                ->default(false);

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();

            // Indexes
            $table->index('website_id');
            $table->index('type');
            $table->index('is_resolved');
            $table->index('sent_at');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
