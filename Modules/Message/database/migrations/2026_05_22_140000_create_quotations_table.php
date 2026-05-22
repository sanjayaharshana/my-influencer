<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('reference', 32)->unique();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
            $table->foreignId('influencer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('message_id')->nullable()->constrained('messages')->nullOnDelete();
            $table->string('type', 16); // package | custom
            $table->string('campaign_name')->nullable();
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('revision_count')->default(0);
            $table->unsignedTinyInteger('reel_count')->default(0);
            $table->unsignedTinyInteger('videos_count')->default(0);
            $table->string('max_video_duration', 32)->nullable();
            $table->date('delivery_date')->nullable();
            $table->string('price', 64)->nullable();
            $table->json('platforms')->nullable();
            $table->boolean('customer_can_upload')->default(false);
            $table->json('audience_tags')->nullable();
            $table->string('package_name')->nullable();
            $table->timestamp('agreement_accepted_at')->nullable();
            $table->timestamps();

            $table->index(['conversation_id', 'created_at']);
            $table->index(['customer_id', 'created_at']);
            $table->index(['influencer_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
