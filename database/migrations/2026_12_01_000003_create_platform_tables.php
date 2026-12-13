<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key', 120)->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        Schema::create('languages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 10)->unique();
            $table->string('name', 80);
            $table->string('native_name', 80);
            $table->string('direction', 3)->default('ltr');
            $table->boolean('active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('supported_currencies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('code', 3)->unique();
            $table->string('name', 80);
            $table->string('symbol', 10);
            $table->unsignedTinyInteger('decimals')->default(2);
            $table->unsignedInteger('rounding_step')->default(0);
            $table->boolean('enabled')->default(true);
            $table->string('source', 20)->default('seed');
            $table->timestamp('synced_at')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('base', 3)->default('USD');
            $table->char('currency', 3);
            $table->decimal('rate', 20, 8);
            $table->string('source', 30);
            $table->timestamp('fetched_at');
            $table->timestamps();
            $table->unique(['base', 'currency']);
        });

        Schema::create('media_files', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('owner_type', 10)->default('system');
            $table->uuid('owner_id')->nullable();
            $table->uuid('project_id')->nullable()->index();
            $table->string('kind', 12);
            $table->string('purpose', 24)->default('library');
            $table->string('disk', 20);
            $table->string('path', 255)->unique();
            $table->string('visibility', 8)->default('private');
            $table->string('original_name', 255);
            $table->string('mime', 100);
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('duration_ms')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('status', 12)->default('pending')->index();
            $table->string('upload_id', 512)->nullable();
            $table->string('checksum', 64)->nullable();
            $table->json('meta')->nullable();
            $table->json('variants')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['owner_type', 'owner_id', 'status']);
            $table->index('purpose');
        });

        Schema::create('site_media', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key', 120)->unique();
            $table->string('label', 160);
            $table->string('group', 60)->index();
            $table->string('kind', 8);
            $table->string('aspect', 12)->nullable();
            $table->string('hint', 255)->nullable();
            $table->foreignUuid('media_file_id')->nullable()->constrained('media_files')->nullOnDelete();
            $table->foreignUuid('poster_media_file_id')->nullable()->constrained('media_files')->nullOnDelete();
            $table->string('alt', 255)->nullable();
            $table->string('fallback_url', 500)->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 60)->unique();
            $table->string('name', 80);
            $table->text('description')->nullable();
            $table->string('badge', 40)->nullable();
            $table->unsignedInteger('usd_monthly_cents')->default(0);
            $table->unsignedTinyInteger('yearly_discount_percent')->default(20);
            $table->unsignedInteger('credits_per_period')->default(0);
            $table->boolean('credits_one_time')->default(false);
            $table->string('rollover', 10)->default('none');
            $table->unsignedTinyInteger('rollover_percent')->nullable();
            $table->unsignedSmallInteger('trial_days')->default(0);
            $table->json('limits')->nullable();
            $table->string('bachs_product_id')->nullable();
            $table->string('bachs_price_monthly_id')->nullable();
            $table->string('bachs_price_yearly_id')->nullable();
            $table->string('status', 12)->default('active')->index();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('features', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key', 60)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->string('group', 40)->index();
            $table->string('status', 10)->default('active');
            $table->string('pause_message')->nullable();
            $table->timestamp('resume_at')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('plan_features', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->foreignUuid('feature_id')->constrained('features')->cascadeOnDelete();
            $table->boolean('enabled')->default(false);
            $table->integer('limit_value')->nullable();
            $table->timestamps();
            $table->unique(['plan_id', 'feature_id']);
        });

        Schema::create('credit_packs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 80);
            $table->unsignedInteger('credits');
            $table->unsignedInteger('bonus_credits')->default(0);
            $table->unsignedInteger('usd_cents');
            $table->string('badge', 40)->nullable();
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->string('bachs_product_id')->nullable();
            $table->string('bachs_price_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        foreach (['credit_packs', 'plan_features', 'features', 'plans', 'site_media', 'media_files', 'exchange_rates', 'supported_currencies', 'languages', 'settings'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
