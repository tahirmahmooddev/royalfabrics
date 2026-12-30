<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $t) {
            $t->id(); $t->string('name',80)->unique(); $t->string('description')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('permissions', function (Blueprint $t) {
            $t->id(); $t->string('name',120)->unique(); $t->string('description')->nullable(); $t->timestamps();
        });
        Schema::create('permission_role', function (Blueprint $t) {
            $t->foreignId('role_id')->constrained()->cascadeOnDelete(); $t->foreignId('permission_id')->constrained()->cascadeOnDelete(); $t->primary(['role_id','permission_id']);
        });
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('first_name',100); $t->string('last_name',100); $t->string('email')->unique(); $t->string('phone',30)->unique(); $t->string('password'); $t->string('password_reset_token_hash')->nullable(); $t->timestamp('password_reset_expires')->nullable(); $t->unsignedInteger('token_version')->default(0); $t->timestamp('reauthenticated_at')->nullable(); $t->string('reauthenticated_session_hash')->nullable(); $t->string('address')->nullable(); $t->string('city',100)->nullable(); $t->string('state',100)->nullable(); $t->string('postal_code',20)->nullable(); $t->string('country',100)->nullable(); $t->string('image')->nullable(); $t->foreignId('role_id')->constrained()->restrictOnDelete(); $t->boolean('is_super_admin')->default(false); $t->boolean('is_active')->default(true); $t->rememberToken(); $t->timestamps(); $t->softDeletes(); $t->index(['role_id','is_active']);
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete(); $t->string('name',100); $t->string('slug',120)->unique(); $t->string('description',2000)->nullable(); $t->string('image')->nullable(); $t->json('seo')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps(); $t->index(['parent_id','is_active']);
        });
        Schema::create('brands', function (Blueprint $t) {
            $t->id(); $t->string('name',100); $t->string('slug')->unique(); $t->text('description')->nullable(); $t->string('logo')->nullable(); $t->string('website')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->restrictOnDelete(); $t->foreignId('brand_id')->constrained()->restrictOnDelete(); $t->foreignId('category_id')->constrained()->restrictOnDelete(); $t->string('name',200); $t->string('slug')->unique(); $t->string('sku')->unique(); $t->longText('description'); $t->string('image')->nullable(); $t->json('images')->nullable(); $t->decimal('price',19,4); $t->decimal('old_price',19,4)->nullable(); $t->decimal('cost_price',19,4)->nullable(); $t->char('cost_currency',3)->nullable(); $t->unsignedInteger('count_in_stock')->default(0); $t->boolean('has_variants')->default(false); $t->json('options')->nullable(); $t->boolean('is_featured')->default(false); $t->string('status',20)->default('draft'); $t->json('seo')->nullable(); $t->decimal('rating',3,2)->default(0); $t->unsignedInteger('num_reviews')->default(0); $t->json('ratings')->nullable(); $t->json('specifications')->nullable(); $t->timestamps(); $t->softDeletes(); $t->index(['status','created_at']); $t->index(['category_id','status','created_at']); $t->index(['brand_id','status','created_at']); $t->index(['is_featured','status']);
        });
        Schema::create('product_variants', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->string('sku')->unique(); $t->json('attributes'); $t->decimal('price',19,4); $t->decimal('compare_at_price',19,4)->nullable(); $t->unsignedInteger('stock')->default(0); $t->string('image')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps(); $t->index(['product_id','is_active']);
        });
        Schema::create('product_images', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->string('path'); $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_primary')->default(false); $t->timestamps(); $t->index(['product_id','sort_order']);
        });
        Schema::create('wishlists', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->timestamps(); $t->unique('user_id');
        });
        Schema::create('wishlist_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('wishlist_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete(); $t->timestamps(); $t->unique(['wishlist_id','product_id','product_variant_id'],'wishlist_product_variant_unique');
        });
        Schema::create('carts', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete(); $t->string('session_id')->nullable()->index(); $t->timestamp('expires_at')->nullable(); $t->timestamps();
        });
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('cart_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->constrained()->restrictOnDelete(); $t->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete(); $t->unsignedInteger('quantity'); $t->decimal('unit_price',19,4); $t->timestamps(); $t->index(['cart_id','product_id']);
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('order_number')->unique(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $t->string('status',30)->default('pending'); $t->string('fulfillment_status',30)->default('unfulfilled'); $t->string('payment_status',30)->default('pending'); $t->json('customer_snapshot'); $t->json('billing_address'); $t->json('shipping_address'); $t->json('coupon_snapshot')->nullable(); $t->json('pricing_snapshot'); $t->json('shipping_snapshot')->nullable(); $t->json('cancellation')->nullable(); $t->char('currency',3); $t->decimal('grand_total',19,4); $t->text('notes')->nullable(); $t->timestamps(); $t->index(['user_id','created_at']); $t->index(['status','created_at']); $t->index(['payment_status','created_at']);
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete(); $t->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete(); $t->string('name'); $t->string('sku')->nullable(); $t->string('image')->nullable(); $t->decimal('price',19,4); $t->unsignedInteger('quantity'); $t->decimal('subtotal',19,4); $t->decimal('discount',19,4)->default(0); $t->decimal('tax',19,4)->default(0); $t->decimal('total',19,4); $t->json('cost_snapshot')->nullable(); $t->json('variant_snapshot')->nullable(); $t->timestamps();
        });
        Schema::create('order_status_histories', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete(); $t->string('old_status')->nullable(); $t->string('new_status'); $t->text('note')->nullable(); $t->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete(); $t->timestamps();
        });
        Schema::create('payment_gateways', function (Blueprint $t) {
            $t->id(); $t->string('code')->unique(); $t->string('name'); $t->boolean('enabled')->default(false); $t->boolean('test_mode')->default(true); $t->json('supported_currencies')->nullable(); $t->json('supported_countries')->nullable(); $t->json('capabilities')->nullable(); $t->json('public_settings')->nullable(); $t->timestamps();
        });
        Schema::create('payment_gateway_credentials', function (Blueprint $t) {
            $t->id(); $t->foreignId('payment_gateway_id')->constrained()->cascadeOnDelete(); $t->text('credentials_encrypted'); $t->timestamps(); $t->unique('payment_gateway_id');
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->restrictOnDelete(); $t->foreignId('payment_gateway_id')->nullable()->constrained()->nullOnDelete(); $t->string('method',30); $t->string('status',30)->default('pending'); $t->string('transaction_id')->nullable(); $t->string('payment_intent_id')->nullable(); $t->decimal('amount',19,4); $t->decimal('amount_paid',19,4)->default(0); $t->decimal('amount_refunded',19,4)->default(0); $t->char('currency',3); $t->timestamp('paid_at')->nullable(); $t->json('gateway_response')->nullable(); $t->timestamps(); $t->index(['order_id','status']); $t->index(['transaction_id']);
        });
        Schema::create('payment_webhook_events', function (Blueprint $t) {
            $t->id(); $t->string('gateway'); $t->string('event_id'); $t->string('event_type'); $t->string('status')->default('received'); $t->json('payload')->nullable(); $t->timestamp('processed_at')->nullable(); $t->text('error')->nullable(); $t->timestamps(); $t->unique(['gateway','event_id']);
        });
        Schema::create('refunds', function (Blueprint $t) {
            $t->id(); $t->foreignId('payment_id')->constrained()->restrictOnDelete(); $t->foreignId('order_id')->constrained()->restrictOnDelete(); $t->decimal('amount',19,4); $t->char('currency',3); $t->string('status',30)->default('pending'); $t->string('reference')->nullable(); $t->text('reason')->nullable(); $t->timestamps();
        });
        Schema::create('inventory_movements', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->restrictOnDelete(); $t->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete(); $t->integer('quantity_delta'); $t->unsignedInteger('quantity_before'); $t->unsignedInteger('quantity_after'); $t->string('reason',40); $t->string('reference',120)->nullable(); $t->text('note')->nullable(); $t->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete(); $t->timestamps(); $t->index(['product_id','created_at']);
        });
        Schema::create('inventory_reservations', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->constrained()->restrictOnDelete(); $t->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete(); $t->unsignedInteger('quantity'); $t->string('status',20)->default('reserved'); $t->timestamp('expires_at')->nullable(); $t->timestamp('released_at')->nullable(); $t->timestamps(); $t->index(['status','expires_at']);
        });
        Schema::create('coupons', function (Blueprint $t) {
            $t->id(); $t->string('code',40)->unique(); $t->string('description',300)->nullable(); $t->string('type',30); $t->decimal('value',19,4); $t->decimal('minimum_order_amount',19,4)->default(0); $t->decimal('maximum_discount',19,4)->nullable(); $t->unsignedInteger('usage_limit')->nullable(); $t->unsignedInteger('usage_count')->default(0); $t->unsignedInteger('per_user_limit')->default(1); $t->timestamp('starts_at')->nullable(); $t->timestamp('expires_at')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps(); $t->index(['code','is_active']);
        });
        Schema::create('coupon_redemptions', function (Blueprint $t) {
            $t->id(); $t->foreignId('coupon_id')->constrained()->restrictOnDelete(); $t->foreignId('order_id')->constrained()->restrictOnDelete(); $t->foreignId('user_id')->constrained()->restrictOnDelete(); $t->string('code',40); $t->string('status',20)->default('reserved'); $t->timestamp('redeemed_at')->nullable(); $t->timestamp('released_at')->nullable(); $t->timestamps(); $t->unique(['coupon_id','order_id']); $t->index(['coupon_id','user_id','status']);
        });
        Schema::create('coupon_user_usages', function (Blueprint $t) {
            $t->id(); $t->foreignId('coupon_id')->constrained()->cascadeOnDelete(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->unsignedInteger('count')->default(0); $t->timestamps(); $t->unique(['coupon_id','user_id']);
        });
        Schema::create('return_requests', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->restrictOnDelete(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $t->string('request_number')->unique(); $t->string('status',30)->default('requested'); $t->string('reason',1000); $t->text('customer_note')->nullable(); $t->text('admin_note')->nullable(); $t->json('items'); $t->timestamp('requested_at')->nullable(); $t->timestamp('approved_at')->nullable(); $t->timestamp('received_at')->nullable(); $t->timestamp('completed_at')->nullable(); $t->timestamps();
        });
        Schema::create('refund_requests', function (Blueprint $t) {
            $t->id(); $t->foreignId('return_request_id')->nullable()->constrained()->nullOnDelete(); $t->foreignId('order_id')->constrained()->restrictOnDelete(); $t->foreignId('payment_id')->nullable()->constrained()->nullOnDelete(); $t->string('status',30)->default('requested'); $t->decimal('amount',19,4); $t->char('currency',3); $t->string('reason')->nullable(); $t->string('gateway_reference')->nullable(); $t->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete(); $t->timestamp('processed_at')->nullable(); $t->timestamps();
        });
        Schema::create('reviews', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->unsignedTinyInteger('rating'); $t->string('title')->nullable(); $t->text('comment')->nullable(); $t->string('status',20)->default('pending'); $t->boolean('is_verified_purchase')->default(false); $t->timestamps(); $t->unique(['product_id','user_id']);
        });
        Schema::create('notifications', function (Blueprint $t) {
            $t->id(); $t->foreignId('recipient_id')->constrained('users')->cascadeOnDelete(); $t->string('type',40); $t->string('event',80)->nullable(); $t->string('title'); $t->text('message'); $t->string('link')->nullable(); $t->string('entity_type')->nullable(); $t->unsignedBigInteger('entity_id')->nullable(); $t->json('metadata')->nullable(); $t->string('dedupe_key')->nullable()->unique(); $t->timestamp('read_at')->nullable(); $t->timestamps(); $t->index(['recipient_id','read_at','created_at']);
        });
        Schema::create('promotions', function (Blueprint $t) {
            $t->id(); $t->string('type',30); $t->string('title'); $t->string('subtitle')->nullable(); $t->string('image')->nullable(); $t->string('link')->nullable(); $t->string('status',20)->default('draft'); $t->timestamp('starts_at')->nullable(); $t->timestamp('ends_at')->nullable(); $t->unsignedInteger('priority')->default(0); $t->json('metadata')->nullable(); $t->timestamps(); $t->index(['type','status','starts_at','ends_at']);
        });
        Schema::create('articles', function (Blueprint $t) {
            $t->id(); $t->string('title',200); $t->string('slug')->unique(); $t->string('excerpt',500); $t->longText('content'); $t->string('image')->nullable(); $t->string('category')->default('General'); $t->json('tags')->nullable(); $t->string('status',20)->default('draft'); $t->timestamp('published_at')->nullable(); $t->json('seo')->nullable(); $t->boolean('is_featured')->default(false); $t->timestamps(); $t->index(['status','published_at']);
        });
        Schema::create('site_settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->default('global')->unique(); $t->json('general')->nullable(); $t->json('contact')->nullable(); $t->json('social')->nullable(); $t->json('business_hours')->nullable(); $t->json('seo')->nullable(); $t->timestamps();
        });
        foreach (['regional_settings','financial_settings','operational_settings','email_settings','seo_settings'] as $table) {
            Schema::create($table, function (Blueprint $t) { $t->id(); $t->string('key')->default('global')->unique(); $t->json('settings'); $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete(); $t->timestamps(); });
        }
        Schema::create('store_policies', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->string('title'); $t->longText('content'); $t->unsignedInteger('version')->default(1); $t->boolean('is_published')->default(false); $t->timestamps();
        });
        Schema::create('operating_expenses', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->string('category',80); $t->decimal('amount',19,4); $t->char('currency',3)->default('PKR'); $t->date('expense_date'); $t->text('note')->nullable(); $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $t->timestamps(); $t->index(['expense_date','category']);
        });
        Schema::create('activities', function (Blueprint $t) {
            $t->id(); $t->string('type',80); $t->string('category',30)->default('other'); $t->string('action',100)->nullable(); $t->string('title',150); $t->string('description',500)->nullable(); $t->string('status',20)->default('success'); $t->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete(); $t->string('entity_type',80)->nullable(); $t->unsignedBigInteger('entity_id')->nullable(); $t->json('metadata')->nullable(); $t->json('changes')->nullable(); $t->string('ip_address',64)->nullable(); $t->string('user_agent',300)->nullable(); $t->string('request_id',100)->nullable(); $t->timestamps(); $t->index(['category','created_at']); $t->index(['entity_type','entity_id']);
        });
        Schema::create('email_outbox', function (Blueprint $t) {
            $t->id(); $t->string('to'); $t->string('subject'); $t->longText('text')->nullable(); $t->longText('html')->nullable(); $t->string('status',20)->default('queued'); $t->unsignedInteger('attempts')->default(0); $t->unsignedInteger('max_attempts')->default(5); $t->timestamp('next_attempt_at')->nullable()->index(); $t->timestamp('locked_at')->nullable(); $t->timestamp('sent_at')->nullable(); $t->text('last_error')->nullable(); $t->timestamp('expires_at')->nullable()->index(); $t->timestamps(); $t->index(['status','next_attempt_at']);
        });
    }

    public function down(): void
    {
        foreach (['email_outbox','activities','operating_expenses','store_policies','seo_settings','email_settings','operational_settings','financial_settings','regional_settings','site_settings','articles','promotions','notifications','reviews','refund_requests','return_requests','coupon_user_usages','coupon_redemptions','coupons','inventory_reservations','inventory_movements','refunds','payment_webhook_events','payments','payment_gateway_credentials','payment_gateways','order_status_histories','order_items','orders','cart_items','carts','wishlist_items','wishlists','product_images','product_variants','products','brands','categories','users','permission_role','permissions','roles'] as $table) Schema::dropIfExists($table);
    }
};
