<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('subject', 200);
            $table->string('status', 12)->default('open')->index();
            $table->string('priority', 10)->default('normal');
            $table->foreignUuid('assigned_admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->uuid('project_id')->nullable();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->unsignedInteger('user_unread')->default(0);
            $table->unsignedInteger('admin_unread')->default(0);
            $table->timestamp('first_response_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('rating_comment')->nullable();
            $table->string('plan_slug', 60)->nullable();
            $table->char('country', 2)->nullable();
            $table->json('tags')->nullable();
            $table->timestamps();
        });

        Schema::create('ticket_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('support_ticket_id')->constrained('support_tickets')->cascadeOnDelete();
            $table->string('author_type', 8);
            $table->uuid('author_id')->nullable();
            $table->text('body');
            $table->json('attachments')->nullable();
            $table->boolean('internal')->default(false);
            $table->timestamps();
            $table->index(['support_ticket_id', 'created_at']);
        });

        Schema::create('canned_replies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 120);
            $table->text('body');
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['canned_replies', 'ticket_messages', 'support_tickets'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
