<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tools', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('category', 40)->index();
            $table->string('icon', 40)->default('sparkles');
            $table->string('summary', 255);
            $table->text('body')->nullable();
            $table->string('feature_key', 60)->nullable();
            $table->boolean('available')->default(false);
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kind', 20)->index();
            $table->string('category', 60)->index();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->json('content')->nullable();
            $table->string('tier', 10)->default('free');
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('question');
            $table->text('answer');
            $table->string('group', 20)->default('general')->index();
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 120);
            $table->string('role', 120)->nullable();
            $table->text('quote');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('help_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('icon', 40)->default('help-circle');
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('help_articles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('help_category_id')->constrained('help_categories')->cascadeOnDelete();
            $table->string('slug', 120)->unique();
            $table->string('title');
            $table->string('summary', 300)->nullable();
            $table->longText('body');
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->unsignedInteger('helpful_yes')->default(0);
            $table->unsignedInteger('helpful_no')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 120);
            $table->string('email');
            $table->string('subject', 200);
            $table->text('message');
            $table->string('ip', 45)->nullable();
            $table->string('status', 12)->default('new')->index();
            $table->timestamps();
        });

        Schema::create('legal_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 60)->index();
            $table->string('title', 160);
            $table->longText('body');
            $table->unsignedInteger('version')->default(1);
            $table->boolean('is_current')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->string('changelog')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->unique(['slug', 'version']);
        });

        Schema::create('legal_acceptances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('legal_document_id')->constrained('legal_documents')->cascadeOnDelete();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('accepted_at');
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('actor_type', 10)->default('system');
            $table->uuid('actor_id')->nullable();
            $table->string('actor_label', 160)->nullable();
            $table->string('action', 100)->index();
            $table->string('subject_type', 120)->nullable();
            $table->uuid('subject_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['actor_type', 'actor_id']);
            $table->index(['subject_type', 'subject_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        foreach (['audit_logs', 'legal_acceptances', 'legal_documents', 'contact_messages', 'help_articles', 'help_categories', 'testimonials', 'faqs', 'templates', 'tools'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
