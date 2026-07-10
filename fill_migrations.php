<?php

$dir = __DIR__.'/database/migrations';
$files = glob($dir.'/*.php');

$schemas = [
    'create_channels_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_enabled')->default(false);
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_brands_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->string('slug')->unique()->nullable();
            $table->string('website')->nullable();
            $table->longText('description')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('is_enabled')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_categories_table' => <<<PHP
            \$table->id();
            \$table->string('name');
            \$table->string('slug')->unique()->nullable();
            \$table->longText('description')->nullable();
            \$table->unsignedSmallInteger('position')->default(0);
            \$table->boolean('is_enabled')->default(false);
            \$table->string('meta_title')->nullable();
            \$table->string('meta_description')->nullable();
            \$table->foreignIdFor(\App\Models\Category::class, 'parent_id')->nullable()->constrained('categories');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_collections_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->string('slug')->unique()->nullable();
            $table->longText('description')->nullable();
            $table->string('type')->nullable();
            $table->string('sort')->nullable();
            $table->string('match_conditions')->nullable();
            $table->dateTimeTz('published_at')->default(now());
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_zones_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('type')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_carriers_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('description')->nullable();
            $table->string('logo')->nullable();
            $table->integer('position')->default(0);
            $table->boolean('is_enabled')->default(false);
            $table->boolean('is_tracking')->default(false);
            $table->string('driver')->nullable();
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_suppliers_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_attributes_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type')->nullable();
            $table->longText('description')->nullable();
            $table->boolean('filterable')->default(false);
            $table->boolean('searchable')->default(false);
            $table->boolean('is_enabled')->default(false);
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_attribute_values_table' => <<<PHP
            \$table->id();
            \$table->string('value');
            \$table->string('key')->nullable();
            \$table->unsignedSmallInteger('position')->default(0);
            \$table->foreignIdFor(\App\Models\Attribute::class)->constrained('attributes')->cascadeOnDelete();
            \$table->timestamps();
PHP,
    'create_tax_providers_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('driver');
            $table->json('config')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_tax_zones_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->json('countries')->nullable();
            $table->json('states')->nullable();
            $table->json('cities')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_tax_rates_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->decimal('rate', 10, 4);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_inventories_table' => <<<'PHP'
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->string('email')->unique();
            $table->string('street_address');
            $table->string('street_address_plus')->nullable();
            $table->string('postal_code');
            $table->string('city');
            $table->string('phone_number')->nullable();
            $table->integer('priority')->default(0);
            $table->decimal('latitude', 11, 5)->nullable();
            $table->decimal('longitude', 10, 5)->nullable();
            $table->boolean('is_default')->default(false);
            $table->unsignedBigInteger('country_id')->nullable(); 
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_discounts_table' => <<<PHP
            \$table->id();
            \$table->string('code')->unique();
            \$table->string('type');
            \$table->decimal('value', 10, 2)->nullable();
            \$table->string('minimum_requirement')->nullable();
            \$table->decimal('minimum_amount', 10, 2)->nullable();
            \$table->boolean('applies_to')->default(false);
            \$table->json('products')->nullable();
            \$table->json('collections')->nullable();
            \$table->integer('usage_limit')->nullable();
            \$table->integer('usage_count')->default(0);
            \$table->boolean('is_enabled')->default(false);
            \$table->timestampTz('start_at')->nullable();
            \$table->timestampTz('end_at')->nullable();
            \$table->foreignIdFor(\App\Models\Zone::class)->nullable()->constrained('zones');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_products_table' => <<<PHP
            \$table->id();
            \$table->string('name');
            \$table->string('slug')->unique()->nullable();
            \$table->string('sku')->unique()->nullable();
            \$table->string('barcode')->unique()->nullable();
            \$table->longText('description')->nullable();
            \$table->integer('security_stock')->nullable()->default(0);
            \$table->boolean('featured')->default(false);
            \$table->boolean('is_visible')->default(false);
            \$table->integer('old_price_amount')->nullable();
            \$table->integer('price_amount')->nullable();
            \$table->integer('cost_amount')->nullable();
            \$table->string('type')->nullable();
            \$table->boolean('backorder')->default(false);
            \$table->boolean('requires_shipping')->default(false);
            \$table->dateTimeTz('published_at')->default(now());
            \$table->string('meta_title')->nullable();
            \$table->string('meta_description')->nullable();
            \$table->foreignIdFor(\App\Models\Product::class, 'parent_id')->nullable()->constrained('products');
            \$table->foreignIdFor(\App\Models\Brand::class)->nullable()->constrained('brands');
            \$table->foreignIdFor(\App\Models\Supplier::class)->nullable()->constrained('suppliers');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_product_variants_table' => <<<PHP
            \$table->id();
            \$table->string('sku')->unique();
            \$table->string('barcode')->nullable();
            \$table->string('name');
            \$table->integer('price_amount')->nullable();
            \$table->integer('cost_amount')->nullable();
            \$table->integer('weight')->nullable();
            \$table->string('weight_unit')->nullable();
            \$table->integer('height')->nullable();
            \$table->integer('width')->nullable();
            \$table->integer('depth')->nullable();
            \$table->string('dimension_unit')->nullable();
            \$table->integer('quantity')->default(0);
            \$table->boolean('requires_shipping')->default(true);
            \$table->boolean('is_visible')->default(true);
            \$table->foreignIdFor(\App\Models\Product::class)->constrained('products');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_reviews_table' => <<<PHP
            \$table->id();
            \$table->string('title');
            \$table->text('content')->nullable();
            \$table->decimal('rating', 2, 1);
            \$table->boolean('recommended')->default(false);
            \$table->string('status')->default('pending');
            \$table->boolean('is_enabled')->default(false);
            \$table->foreignIdFor(\App\Models\Product::class)->constrained('products');
            \$table->foreignIdFor(\App\Models\User::class, 'customer_id')->constrained('users');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_prices_table' => <<<'PHP'
            $table->id();
            $table->decimal('amount', 20, 2);
            $table->string('currency_code');
            $table->morphs('priceable');
            $table->timestamps();
            $table->softDeletes();
PHP,
    'create_orders_table' => <<<PHP
            \$table->id();
            \$table->string('number', 32);
            \$table->integer('price_amount')->nullable();
            \$table->string('status', 32);
            \$table->string('currency_code');
            \$table->text('notes')->nullable();
            \$table->foreignIdFor(\App\Models\Order::class, 'parent_order_id')->nullable()->constrained('orders');
            \$table->unsignedBigInteger('payment_method_id')->nullable();
            \$table->foreignIdFor(\App\Models\Channel::class)->constrained('channels');
            \$table->foreignIdFor(\App\Models\User::class, 'customer_id')->constrained('users');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_order_items_table' => <<<PHP
            \$table->id();
            \$table->integer('quantity');
            \$table->decimal('unit_price_amount', 20, 2);
            \$table->decimal('total_amount', 20, 2);
            \$table->string('product_type')->nullable();
            \$table->string('status')->default('pending');
            \$table->foreignIdFor(\App\Models\Order::class)->constrained('orders');
            \$table->foreignIdFor(\App\Models\Product::class)->nullable()->constrained('products');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_attribute_product_table' => <<<PHP
            \$table->foreignIdFor(\App\Models\Attribute::class)->constrained('attributes');
            \$table->foreignIdFor(\App\Models\Product::class)->constrained('products');
            \$table->string('value')->nullable();
PHP,
    'create_attribute_value_product_variant_table' => <<<PHP
            \$table->foreignIdFor(\App\Models\AttributeValue::class)->constrained('attribute_values');
            \$table->foreignIdFor(\App\Models\ProductVariant::class)->constrained('product_variants');
PHP
];

foreach ($files as $file) {
    $content = file_get_contents($file);
    foreach ($schemas as $key => $schema) {
        if (strpos($file, $key) !== false) {
            $pattern = '/(Schema::create\(\'[a-zA-Z0-9_]+\',\s*function\s*\(Blueprint\s*\$table\)\s*\{)(.*?)(\}\);)/s';
            $newContent = preg_replace($pattern, "\$1\n".$schema."\n        \$3", $content);
            file_put_contents($file, $newContent);
            echo 'Updated '.basename($file)."\n";
            break;
        }
    }
}
echo 'Done.';
