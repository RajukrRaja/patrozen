<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_visitors', function (Blueprint $table) {
            $table->id();
            $table->char('identity', 64)->unique();
            $table->timestamp('first_seen_at');
            $table->timestamp('last_seen_at')->index();
        });

        Schema::create('analytics_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_id')->constrained('analytics_visitors')->cascadeOnDelete();
            $table->timestamp('started_at')->index();
            $table->timestamp('last_seen_at')->index();
            $table->string('channel', 24);
            $table->string('source', 100);
            $table->string('medium', 80)->nullable();
            $table->string('campaign', 100)->nullable();
            $table->string('device', 20);
            $table->string('browser', 24);
            $table->string('landing_path', 240);
            $table->string('exit_path', 240);
            $table->unsignedInteger('pageviews')->default(0);
            $table->unsignedInteger('engaged_seconds')->default(0);
            $table->unsignedInteger('leads')->default(0);
            $table->unsignedInteger('contact_clicks')->default(0);
            $table->boolean('returning')->default(false);
            $table->index(['visitor_id', 'last_seen_at']);
            $table->index(['started_at', 'channel']);
        });

        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('analytics_sessions')->cascadeOnDelete();
            $table->uuid('event_key')->unique();
            $table->string('type', 24);
            $table->string('path', 240);
            $table->timestamp('occurred_at')->index();
            $table->index(['type', 'occurred_at']);
            $table->index(['session_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_events');
        Schema::dropIfExists('analytics_sessions');
        Schema::dropIfExists('analytics_visitors');
    }
};
