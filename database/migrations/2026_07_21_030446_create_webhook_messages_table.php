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
        Schema::create('webhook_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('webhook_id')->constrained()->cascadeOnDelete();
            $table->string('event_name');
            $table->text('event_description')->nullable();
            $table->timestamp('event_created_at')->nullable();
            $table->text('content')->nullable();
            $table->string('username')->nullable();
            $table->string('avatar_url')->nullable();
            $table->json('embeds')->nullable();
            $table->json('attachments')->nullable();
            $table->json('payload');
            $table->timestamps();

            $table->index(['webhook_id', 'event_created_at']);
            $table->index('event_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_messages');
    }
};
