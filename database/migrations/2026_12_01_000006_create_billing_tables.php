<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('last_ip', 45)->nullable();
            $table->string('last_ua', 255)->nullable();
            $table->string('bachs_customer_id')->nullable()->index();
            $table->boolean('tracking_opt_out')->default(false);
            $table->string('twclid')->nullable();
            $table->string('fbclid')->nullable();
            $table->string('ttclid')->nullable();
            $table->string('fbc')->nullable();
            $table->string('ttp')->nullable();
            $table->string('phone', 40)->nullable();
            $table->timestamp('signup_credits_granted_at')->nullable();
            $table->timestamp('trial_used_at')->nullable();
            $table->string('billing_name')->nullable();
            $table->string('billing_address', 300)->nullable();
            $table->string('billing_tax_id', 60)->nullable();
        });

        Schema::table('plans', function (Blueprint $table) {
            // Used instead of the normal product when the customer already had their one trial (Bachs trials live on the product).
            $table->string('bachs_notrial_monthly_id')->nullable();
            $table->string('bachs_notrial_yearly_id')->nullable();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('plan_id')->constrained('plans');
            $table->string('period', 8)->default('monthly');
            $table->string('status', 24)->index(); // trialing, active, past_due, cancel_at_period_end, canceled, expired
            $table->string('bachs_subscription_id')->nullable()->unique();
            $table->timestamp('current_period_start')->nullable();
            $table->timestamp('current_period_end')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->string('cancel_reason', 120)->nullable();
            $table->char('currency', 3)->default('USD');
            $table->unsignedBigInteger('amount_minor')->default(0);
            $table->unsignedInteger('usd_cents')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });

        Schema::create('subscription_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('subscription_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 60);
            $table->string('source', 20)->default('webhook');
            $table->json('data')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 120);
            $table->string('code', 40)->nullable()->unique(); // null = automatic promotion
            $table->string('type', 10)->default('percent');   // percent | fixed
            $table->unsignedInteger('value');                 // percent (1-100) or USD cents
            $table->string('duration', 10)->default('once');  // once | repeating | forever
            $table->unsignedSmallInteger('duration_months')->nullable();
            $table->string('applies_to', 8)->default('all');  // all | plans | packs
            $table->json('plan_slugs')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('max_redemptions')->nullable();
            $table->unsignedSmallInteger('per_user_limit')->default(1);
            $table->boolean('stackable')->default(false);
            $table->boolean('active')->default(true);
            $table->unsignedInteger('redeemed_count')->default(0);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 12); // plan | pack
            $table->foreignUuid('plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $table->foreignUuid('credit_pack_id')->nullable()->constrained('credit_packs')->nullOnDelete();
            $table->foreignUuid('subscription_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('coupon_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 24)->index(); // open, incomplete, succeeded, failed, refunded, partially_refunded
            $table->string('provider', 12)->default('bachs');
            $table->string('provider_payment_id')->nullable()->unique();
            $table->string('provider_checkout_id')->nullable()->index();
            $table->unsignedBigInteger('original_amount_minor')->default(0);
            $table->char('original_currency', 3)->default('USD');
            $table->unsignedBigInteger('charged_amount_minor')->default(0);
            $table->char('charged_currency', 3)->default('USD');
            $table->decimal('exchange_rate', 18, 8)->default(1);
            $table->unsignedInteger('usd_cents')->default(0);
            $table->unsignedInteger('discount_usd_cents')->default(0);
            $table->unsignedBigInteger('refunded_minor')->default(0);
            $table->unsignedInteger('credits_granted')->default(0);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('payment_id')->constrained()->cascadeOnDelete();
            $table->string('number', 30)->unique();
            $table->char('currency', 3);
            $table->unsignedBigInteger('amount_minor');
            $table->unsignedInteger('usd_cents');
            $table->json('lines');
            $table->json('billed_to')->nullable();
            $table->timestamp('issued_at');
            $table->timestamps();
        });

        Schema::create('coupon_redemptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('coupon_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('discount_usd_cents')->default(0);
            $table->timestamps();
        });

        Schema::create('credit_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 12); // grant, purchase, spend, reserve, release, refund, expiry, adjustment
            $table->string('bucket', 12); // plan | purchased | bonus
            $table->integer('amount');    // signed
            $table->integer('balance_after');
            $table->timestamp('expires_at')->nullable();
            $table->uuid('reservation_id')->nullable()->index();
            $table->foreignUuid('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference', 120)->nullable();
            $table->string('reason', 255)->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('credit_reservations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('amount');
            $table->json('breakdown'); // bucket => amount held
            $table->string('status', 10)->default('held'); // held | confirmed | released
            $table->string('reference', 120)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });

        Schema::create('webhook_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('provider', 12);
            $table->string('event_id', 120);
            $table->string('type', 120)->index();
            $table->longText('payload');
            $table->string('status', 12)->default('received'); // received | processed | failed | ignored
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->text('error')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->unique(['provider', 'event_id']);
        });

        Schema::create('feature_pauses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('feature_id')->constrained()->cascadeOnDelete();
            $table->string('scope', 10)->default('all'); // all | plan | country | user
            $table->string('scope_value', 80)->nullable();
            $table->string('message')->nullable();
            $table->timestamp('resume_at')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('feature_overrides', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('feature_id')->constrained()->cascadeOnDelete();
            $table->boolean('enabled')->default(true);
            $table->integer('limit_value')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('reason', 255)->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'feature_id']);
        });

        Schema::create('usage_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->uuid('project_id')->nullable()->index();
            $table->string('type', 16); // job | credits | video_seconds | images
            $table->unsignedInteger('amount');
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'type', 'created_at']);
        });

        Schema::create('tracking_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('event_uuid');
            $table->foreignUuid('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('platform', 10);
            $table->string('event', 40);
            $table->char('country', 2)->nullable();
            $table->string('status', 12)->default('queued'); // queued | sent | failed | skipped
            $table->string('skip_reason', 60)->nullable();
            $table->json('payload')->nullable();
            $table->json('response')->nullable();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->unique(['platform', 'event_uuid']);
            $table->index(['status', 'platform']);
        });
    }

    public function down(): void
    {
        foreach (['tracking_events', 'usage_events', 'feature_overrides', 'feature_pauses', 'webhook_events', 'credit_reservations', 'credit_transactions', 'coupon_redemptions', 'invoices', 'payments', 'coupons', 'subscription_events', 'subscriptions'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn(['bachs_notrial_monthly_id', 'bachs_notrial_yearly_id']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bachs_customer_id', 'tracking_opt_out', 'twclid', 'fbclid', 'ttclid', 'fbc', 'ttp', 'phone', 'signup_credits_granted_at', 'trial_used_at', 'billing_name', 'billing_address', 'billing_tax_id']);
        });
    }
};
