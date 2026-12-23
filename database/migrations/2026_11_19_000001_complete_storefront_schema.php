<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'name')) {
                $table->string('name')->nullable();
            }
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable();
            }
            if (! Schema::hasColumn('users', 'password')) {
                $table->string('password')->nullable();
            }
            if (! Schema::hasColumn('users', 'profile_image')) {
                $table->string('profile_image')->nullable();
            }
            if (! Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('active');
            }
            if (! Schema::hasColumn('users', 'settings')) {
                $table->json('settings')->nullable();
            }
            if (! Schema::hasColumn('users', 'country')) {
                $table->string('country', 100)->nullable();
            }
            if (! Schema::hasColumn('users', 'city')) {
                $table->string('city', 100)->nullable();
            }
            if (! Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }
            if (! Schema::hasColumn('users', 'remember_token')) {
                $table->rememberToken();
            }
            if (! Schema::hasColumn('users', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        DB::table('users')->whereNull('phone')->whereNotNull('phone_number')->update([
            'phone' => DB::raw('phone_number'),
        ]);
        DB::table('users')->whereNull('password')->whereNotNull('password_hash')->update([
            'password' => DB::raw('password_hash'),
        ]);
        DB::table('users')->whereNull('name')->orderBy('user_id')->chunkById(100, function ($users): void {
            foreach ($users as $user) {
                DB::table('users')->where('user_id', $user->user_id)->update([
                    'name' => trim($user->first_name.' '.$user->last_name),
                ]);
            }
        }, 'user_id');

        Schema::table('categories', function (Blueprint $table): void {
            if (! Schema::hasColumn('categories', 'name')) {
                $table->string('name')->nullable();
            }
            if (! Schema::hasColumn('categories', 'image')) {
                $table->string('image')->nullable();
            }
            if (! Schema::hasColumn('categories', 'image_url')) {
                $table->string('image_url')->nullable();
            }
            if (! Schema::hasColumn('categories', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (! Schema::hasColumn('categories', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
            $table->text('description')->nullable()->change();
        });

        DB::table('categories')->whereNull('name')->whereNotNull('category_name')->update([
            'name' => DB::raw('category_name'),
        ]);

        $stockColumnAdded = ! Schema::hasColumn('products', 'stock');

        Schema::table('products', function (Blueprint $table): void {
            if (! Schema::hasColumn('products', 'name')) {
                $table->string('name')->nullable();
            }
            if (! Schema::hasColumn('products', 'stock')) {
                $table->integer('stock')->default(0);
            }
            if (! Schema::hasColumn('products', 'sku')) {
                $table->string('sku')->nullable()->unique();
            }
            if (! Schema::hasColumn('products', 'gender')) {
                $table->string('gender')->nullable()->index();
            }
            if (! Schema::hasColumn('products', 'image')) {
                $table->string('image')->nullable();
            }
            if (! Schema::hasColumn('products', 'sizes')) {
                $table->json('sizes')->nullable();
            }
            if (! Schema::hasColumn('products', 'colors')) {
                $table->json('colors')->nullable();
            }
            if (! Schema::hasColumn('products', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (! Schema::hasColumn('products', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
            $table->foreignId('category_id')->nullable()->change();
            $table->text('description')->nullable()->change();
        });

        DB::table('products')->whereNull('name')->whereNotNull('product_name')->update([
            'name' => DB::raw('product_name'),
        ]);
        if ($stockColumnAdded) {
            DB::table('products')->update(['stock' => DB::raw('stock_quantity')]);
        }

        if (! Schema::hasTable('variants')) {
            Schema::create('variants', function (Blueprint $table): void {
                $table->bigIncrements('variant_id');
                $table->foreignId('product_id')->constrained('products', 'product_id')->cascadeOnDelete();
                $table->string('size', 20);
                $table->string('color', 40);
                $table->integer('stock')->default(0);
                $table->decimal('price', 10, 2)->nullable();
                $table->timestamps();
                $table->unique(['product_id', 'size', 'color']);
            });
        }

        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'order_number')) {
                $table->string('order_number')->nullable()->unique();
            }
            if (! Schema::hasColumn('orders', 'transaction_id')) {
                $table->uuid('transaction_id')->nullable()->unique();
            }
            if (! Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method')->nullable();
            }
            if (! Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status')->default('pending');
            }
            if (! Schema::hasColumn('orders', 'payment_slip')) {
                $table->string('payment_slip')->nullable();
            }
            if (! Schema::hasColumn('orders', 'stripe_checkout_session_id')) {
                $table->string('stripe_checkout_session_id')->nullable();
            }
            if (! Schema::hasColumn('orders', 'stripe_checkout_url')) {
                $table->text('stripe_checkout_url')->nullable();
            }
            if (! Schema::hasColumn('orders', 'stripe_payment_intent_id')) {
                $table->string('stripe_payment_intent_id')->nullable();
            }
            if (! Schema::hasColumn('orders', 'reservation_expires_at')) {
                $table->timestamp('reservation_expires_at')->nullable();
            }
            if (! Schema::hasColumn('orders', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->nullable();
            }
            if (! Schema::hasColumn('orders', 'tax')) {
                $table->decimal('tax', 10, 2)->nullable();
            }
            if (! Schema::hasColumn('orders', 'delivery_fee')) {
                $table->decimal('delivery_fee', 10, 2)->nullable();
            }
            if (! Schema::hasColumn('orders', 'total')) {
                $table->decimal('total', 10, 2)->nullable();
            }
            if (! Schema::hasColumn('orders', 'shipping_name')) {
                $table->string('shipping_name')->nullable();
            }
            if (! Schema::hasColumn('orders', 'shipping_phone')) {
                $table->string('shipping_phone', 30)->nullable();
            }
            if (! Schema::hasColumn('orders', 'shipping_address')) {
                $table->text('shipping_address')->nullable();
            }
            if (! Schema::hasColumn('orders', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (! Schema::hasColumn('orders', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
            $table->foreignId('user_id')->nullable()->change();
            $table->foreignId('address_id')->nullable()->change();
            $table->foreignId('created_by_staff_id')->nullable()->change();
            $table->enum('order_type', ['online', 'pos'])->nullable()->change();
            $table->decimal('total_amount', 10, 2)->nullable()->change();
            $table->string('status')->default('pending')->change();
        });
        DB::table('orders')->whereNull('created_at')->update([
            'created_at' => DB::raw('order_date'),
        ]);

        Schema::table('order_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('order_items', 'variant_id')) {
                $table->foreignId('variant_id')->nullable()->constrained('variants', 'variant_id')->nullOnDelete();
            }
            if (! Schema::hasColumn('order_items', 'product_name')) {
                $table->string('product_name')->nullable();
            }
            if (! Schema::hasColumn('order_items', 'size')) {
                $table->string('size', 20)->nullable();
            }
            if (! Schema::hasColumn('order_items', 'color')) {
                $table->string('color', 40)->nullable();
            }
            if (! Schema::hasColumn('order_items', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (! Schema::hasColumn('order_items', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users', 'user_id')->nullOnDelete();
                $table->string('role')->nullable();
                $table->string('action');
                $table->text('detail')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('inventory_reservations')) {
            Schema::create('inventory_reservations', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('order_id')->constrained('orders', 'order_id')->cascadeOnDelete();
                $table->foreignId('order_item_id')->constrained('order_items', 'order_item_id')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products', 'product_id')->cascadeOnDelete();
                $table->foreignId('variant_id')->nullable()->constrained('variants', 'variant_id')->nullOnDelete();
                $table->unsignedInteger('quantity');
                $table->timestamp('expires_at');
                $table->timestamp('released_at')->nullable();
                $table->timestamp('committed_at')->nullable();
                $table->timestamps();
                $table->unique('order_item_id');
            });
        }

        if (! Schema::hasTable('custom_clothing_requests')) {
            Schema::create('custom_clothing_requests', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
                $table->string('title', 180);
                $table->text('description');
                $table->decimal('budget', 10, 2)->nullable();
                $table->string('currency', 3);
                $table->date('requested_delivery_at')->nullable();
                $table->string('status')->default('open');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('tailoring_bids')) {
            Schema::create('tailoring_bids', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('custom_clothing_request_id')->constrained('custom_clothing_requests')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
                $table->decimal('amount', 10, 2);
                $table->string('currency', 3);
                $table->text('proposal');
                $table->string('status')->default('submitted');
                $table->timestamps();
                $table->unique(['custom_clothing_request_id', 'user_id']);
            });
        }

        if (! Schema::hasTable('return_requests')) {
            Schema::create('return_requests', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('order_id')->constrained('orders', 'order_id')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
                $table->text('reason');
                $table->string('status')->default('requested');
                $table->timestamp('accepted_at')->nullable();
                $table->timestamps();
                $table->unique(['order_id', 'user_id']);
            });
        }

        if (! Schema::hasTable('api_refresh_tokens')) {
            Schema::create('api_refresh_tokens', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
                $table->string('token_hash', 64)->unique();
                $table->json('scopes');
                $table->timestamp('expires_at');
                $table->timestamp('revoked_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('client_sync_operations')) {
            Schema::create('client_sync_operations', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
                $table->uuid('operation_id');
                $table->json('result')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'operation_id']);
            });
        }

        if (! Schema::hasTable('wishlist_items')) {
            Schema::create('wishlist_items', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products', 'product_id')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['user_id', 'product_id']);
            });
        }

        if (! Schema::hasColumn('cart_items', 'user_id')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable()->constrained('users', 'user_id')->cascadeOnDelete();
            });
        }
        if (! Schema::hasColumn('cart_items', 'variant_id')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->foreignId('variant_id')->nullable()->constrained('variants', 'variant_id')->nullOnDelete();
            });
        }
        if (! Schema::hasColumn('cart_items', 'variant_key')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->unsignedBigInteger('variant_key')->default(0);
            });
        }
        if (! Schema::hasColumn('cart_items', 'updated_at')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->timestamp('updated_at')->nullable();
            });
        }
        if (! Schema::hasColumn('cart_items', 'created_at')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('processed_webhook_events')) {
            Schema::create('processed_webhook_events', function (Blueprint $table): void {
                $table->id();
                $table->string('provider');
                $table->string('event_id');
                $table->string('event_type');
                $table->timestamp('processed_at');
                $table->timestamps();
                $table->unique(['provider', 'event_id']);
            });
        }

        if (! Schema::hasTable('analytics_events')) {
            Schema::create('analytics_events', function (Blueprint $table): void {
                $table->id();
                $table->uuid('event_id')->unique();
                $table->string('event_name');
                $table->foreignId('user_id')->nullable()->constrained('users', 'user_id')->nullOnDelete();
                $table->json('payload');
                $table->timestamp('occurred_at');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('fulfillment_events')) {
            Schema::create('fulfillment_events', function (Blueprint $table): void {
                $table->id();
                $table->uuid('event_id')->unique();
                $table->foreignId('order_id')->constrained('orders', 'order_id')->cascadeOnDelete();
                $table->json('payload');
                $table->timestamp('dispatched_at');
                $table->timestamps();
            });
        }
    }

    public function down(): void {}
};
