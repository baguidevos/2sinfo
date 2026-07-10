# Laravel Shopper - Database Migrations

## Overview

Package: `shopper/core`
Repository: [shopperlabs/shopper](https://github.com/shopperlabs/shopper) (branch 2.x)
Total Migration Files: **64**

## Complete Migration Files List

| # | File Name | Date | Description |
|---|-----------|------|-------------|
| 1 | `2019_11_18_220125_create_permission_tables.php` | 2019-11-18 | Permissions system |
| 2 | `2020_00_00_000001_create_countries_table.php` | 2020 | Countries reference data |
| 3 | `2020_00_00_000001_create_currencies_table.php` | 2020 | Currencies reference data |
| 4 | `2020_00_00_000001_create_settings_table.php` | 2020 | Application settings |
| 5 | `2020_00_01_000000_create_user_addresses_table.php.php` | 2020 | User addresses |
| 6 | `2020_00_02_000001_add_two_factor_columns_to_users_table.php` | 2020 | 2FA columns |
| 7 | `2020_00_02_000001_create_channels_table.php` | 2020 | Sales channels |
| 8 | `2020_00_02_000002_create_inventories_table.php` | 2020 | Inventory/warehouse |
| 9 | `2020_00_02_000003_create_categories_table.php` | 2020 | Product categories |
| 10 | `2020_00_02_000004_create_brands_table.php` | 2020 | Product brands |
| 11 | `2020_00_02_000005_create_collections_table.php` | 2020 | Product collections |
| 12 | `2020_00_02_000006_create_products_table.php` | 2020 | Products |
| 13 | `2020_00_02_000007_create_attributes_table.php` | 2020 | Product attributes |
| 14 | `2020_00_02_000007_create_carriers_table.php` | 2020 | Shipping carriers |
| 15 | `2020_00_02_000008_create_payment_methods_table.php` | 2020 | Payment methods |
| 16 | `2020_00_02_000009_create_discounts_table.php` | 2020 | Discounts/coupons |
| 17 | `2020_00_02_000010_create_reviews_table.php` | 2020 | Product reviews |
| 18 | `2020_00_03_000001_create_orders_table.php` | 2020 | Orders |
| 19 | `2020_00_03_000002_create_order_shippings_table.php` | 2020 | Order shipping info |
| 20 | `2020_00_03_000002_create_users_geolocation_history_table.php` | 2020 | User location history |
| 21 | `2020_00_03_000003_create_order_items_table.php` | 2020 | Order line items |
| 22 | `2020_00_03_000004_create_order_refunds_table.php` | 2020 | Order refunds |
| 23 | `2021_01_18_174504_create_legals_table.php` | 2021 | Legal pages |
| 24 | `2021_02_10_153239_create_product_has_relations_table.php` | 2021 | Product relations (upsells, cross-sells) |
| 25 | `2023_07_25_044432_add_icon_column.php` | 2023 | Add icon column |
| 26 | `2023_07_28_095404_create_attribute_product_table.php` | 2023 | Attribute-product pivot |
| 27 | `2023_09_21_063717_rename_requires_shipping_columns_on_products_table.php` | 2023 | Rename shipping columns |
| 28 | `2024_03_28_084412_add_metadata-fields_table.php` | 2024 | Metadata fields |
| 29 | `2024_04_23_104020_create_zones_table.php` | 2024 | Shipping zones |
| 30 | `2024_06_10_071333_create_carrier_options_table.php` | 2024 | Carrier options/rates |
| 31 | `2024_07_06_161600_create_order_addresses_table.php` | 2024 | Order addresses |
| 32 | `2024_07_06_174243_add_columns_to_orders_table.php` | 2024 | Additional order columns |
| 33 | `2024_12_06_191438_add_zone_id_column_to_discounts_table.php` | 2024 | Zone FK on discounts |
| 34 | `2024_12_07_142851_create_product_variants_table.php` | 2024 | Product variants |
| 35 | `2024_12_09_012530_create_prices_table.php` | 2024 | Prices table |
| 36 | `2024_12_09_012533_add_is_enable_column_channels_table.php` | 2024 | Channel enabled status |
| 37 | `2024_12_28_164020_create_variant_attribute_value_table.php` | 2024 | Variant-attribute pivot |
| 38 | `2025_02_15_103103_add_is_enabled_column_to_currencies_table.php` | 2025 | Currency enabled status |
| 39 | `2026_01_17_000001_update_carrier_options_unique_constraint.php` | 2026-01 | Carrier options constraint |
| 40 | `2026_01_19_000001_update_product_variants_sku_unique_constraint.php` | 2026-01 | Variant SKU constraint |
| 41 | `2026_01_21_000001_add_driver_column_to_carriers_table.php` | 2026-01 | Carrier driver |
| 42 | `2026_01_22_000001_add_state_column_to_address_tables.php` | 2026-01 | State column addresses |
| 43 | `2026_01_23_000001_add_archived_at_column_to_orders_table.php` | 2026-01 | Order archive date |
| 44 | `2026_01_23_000002_update_attribute_values_key_unique_constraint.php` | 2026-01 | Attribute constraint |
| 45 | `2026_01_25_000001_create_suppliers_table.php` | 2026-01 | Suppliers |
| 46 | `2026_01_25_000002_add_supplier_id_column_to_products_table.php` | 2026-01 | Product supplier FK |
| 47 | `2026_01_25_000003_add_fulfillment_status_column_to_order_items_table.php` | 2026-01 | Fulfillment status |
| 48 | `2026_01_25_000004_add_order_shipping_id_column_to_order_items_table.php` | 2026-01 | Shipping FK order items |
| 49 | `2026_01_27_000001_update_zones_metadata_column_to_jsonb.php` | 2026-01 | JSONB metadata |
| 50 | `2026_01_30_095257_rename_canceled_at_to_cancelled_at_on_orders_table.php` | 2026-01 | Typo fix |
| 51 | `2026_02_11_000001_create_product_tags_table.php` | 2026-02 | Product tags |
| 52 | `2026_02_22_000001_add_payment_and_shipping_status_to_orders_table.php` | 2026-02 | Payment/shipping status |
| 53 | `2026_02_22_000001_add_status_to_order_shipping_and_create_events_table.php` | 2026-02 | Shipping status + events |
| 54 | `2026_02_24_000001_create_tax_providers_table.php` | 2026-02 | Tax providers |
| 55 | `2026_02_24_000002_create_tax_zones_table.php` | 2026-02 | Tax zones |
| 56 | `2026_02_24_000003_create_tax_rates_table.php` | 2026-02 | Tax rates |
| 57 | `2026_02_25_000001_add_tax_amount_to_orders_table.php` | 2026-02 | Order tax amount |
| 58 | `2026_02_25_000002_add_tax_columns_to_order_items_table.php` | 2026-02 | Order item tax |
| 59 | `2026_02_25_000003_create_order_tax_lines_table.php` | 2026-02 | Tax line items |
| 60 | `2026_02_25_000004_add_allow_backorder_to_products_table.php` | 2026-02 | Backorder support |
| 61 | `2026_02_25_000005_make_user_id_nullable_on_inventory_histories_table.php` | 2026-02 | Nullable user FK |
| 62 | `2026_02_26_000001_add_status_indexes_to_orders_table.php` | 2026-02 | Order status indexes |
| 63 | `2026_03_10_000000_rename_two_factor_columns_on_users_table.php` | 2026-03 | 2FA column rename |
| 64 | `2026_05_06_000001_add_discount_columns_to_orders_table.php` | 2026-05 | Order discount columns |

---

## Main Tables Schema Details

### 1. Products Table

```php
Schema::create('products', function (Blueprint $table) {
    // Common fields (id, created_at, updated_at, deleted_at)
    $this->addCommonFields($table, true);

    $table->string('name');
    $table->string('slug')->unique()->nullable();
    $table->string('sku')->unique()->nullable();
    $table->string('barcode')->unique()->nullable();
    $table->longText('description')->nullable();
    $table->integer('security_stock')->nullable()->default(0);
    $table->boolean('featured')->default(false);
    $table->boolean('is_visible')->default(false);
    $table->integer('old_price_amount')->nullable();
    $table->integer('price_amount')->nullable();
    $table->integer('cost_amount')->nullable();
    $table->string('type')->nullable();
    $table->boolean('backorder')->default(false);
    $table->boolean('requires_shipping')->default(false);
    $table->dateTimeTz('published_at')->default(now());

    // SEO fields
    $this->addSeoFields($table);

    // Shipping fields
    $this->addShippingFields($table);

    // Foreign Keys
    $table->foreignId('parent_id')->nullable()->constrained('products');
    $table->foreignId('brand_id')->nullable()->constrained('brands');
});
```

**Columns:**

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigIncrements | PRIMARY KEY |
| name | string | NOT NULL |
| slug | string | UNIQUE, nullable |
| sku | string | UNIQUE, nullable |
| barcode | string | UNIQUE, nullable |
| description | longText | nullable |
| security_stock | integer | nullable, default 0 |
| featured | boolean | default false |
| is_visible | boolean | default false |
| old_price_amount | integer | nullable |
| price_amount | integer | nullable |
| cost_amount | integer | nullable |
| type | string | nullable |
| backorder | boolean | default false |
| requires_shipping | boolean | default false |
| published_at | dateTimeTz | default now() |
| parent_id | unsignedBigInteger | nullable, FK → products |
| brand_id | unsignedBigInteger | nullable, FK → brands |
| created_at, updated_at, deleted_at | timestamps | nullable |

---

### 2. Orders Table

```php
Schema::create('orders', function (Blueprint $table) {
    $this->addCommonFields($table, true);

    $table->string('number', 32);
    $table->integer('price_amount')->nullable();
    $table->string('status', 32);
    $table->string('currency_code');
    $table->text('notes')->nullable();

    $table->foreignId('parent_order_id')->nullable()->constrained('orders');
    $table->foreignId('payment_method_id')->constrained('payment_methods');
    $table->foreignId('channel_id')->constrained('channels');
    $table->foreignId('customer_id')->constrained('users');
});
```

**Columns:**

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigIncrements | PRIMARY KEY |
| number | string(32) | NOT NULL |
| price_amount | integer | nullable |
| status | string(32) | NOT NULL |
| currency_code | string | NOT NULL |
| notes | text | nullable |
| parent_order_id | unsignedBigInteger | nullable, FK → orders |
| payment_method_id | unsignedBigInteger | FK → payment_methods |
| channel_id | unsignedBigInteger | FK → channels |
| customer_id | unsignedBigInteger | FK → users |
| created_at, updated_at, deleted_at, creator_id | timestamps + soft deletes |

---

### 3. Categories Table

```php
Schema::create('categories', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('name');
    $table->string('slug')->unique()->nullable();
    $table->longText('description')->nullable();
    $table->unsignedSmallInteger('position')->default(0);
    $table->boolean('is_enabled')->default(false);

    $this->addSeoFields($table);
    $table->foreignId('parent_id')->nullable()->constrained('categories');
});
```

**Columns:**

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigIncrements | PRIMARY KEY |
| name | string | NOT NULL |
| slug | string | UNIQUE, nullable |
| description | longText | nullable |
| position | unsignedSmallInteger | default 0 |
| is_enabled | boolean | default false |
| parent_id | unsignedBigInteger | nullable, FK → categories (self-ref) |
| created_at, updated_at, deleted_at | timestamps | |

---

### 4. Brands Table

```php
Schema::create('brands', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('name');
    $table->string('slug')->unique()->nullable();
    $table->string('website')->nullable();
    $table->longText('description')->nullable();
    $table->unsignedSmallInteger('position')->default(0);
    $table->boolean('is_enabled')->default(false);

    $this->addSeoFields($table);
});
```

**Columns:**

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigIncrements | PRIMARY KEY |
| name | string | NOT NULL |
| slug | string | UNIQUE, nullable |
| website | string | nullable |
| description | longText | nullable |
| position | unsignedSmallInteger | default 0 |
| is_enabled | boolean | default false |
| created_at, updated_at, deleted_at | timestamps | |

---

### 5. Collections Table

```php
Schema::create('collections', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('name');
    $table->string('slug')->unique()->nullable();
    $table->longText('description')->nullable();
    $table->string('type')->nullable();
    $table->string('sort')->nullable();
    $table->string('match_conditions')->nullable();
    $table->dateTimeTz('published_at')->default(now());

    $this->addSeoFields($table);
});
```

**Pivot: collection_rules**

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigIncrements | PRIMARY KEY |
| rule | string | NOT NULL |
| operator | string | NOT NULL |
| value | string | NOT NULL |
| collection_id | unsignedBigInteger | FK → collections |
| created_at, updated_at, deleted_at | timestamps | |

---

### 6. Inventories Table (Warehouse)

```php
Schema::create('inventories', function (Blueprint $table) {
    $this->addCommonFields($table);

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

    $table->foreignId('country_id')->constrained('countries');
});
```

**Inventory Histories (Stock Tracking):**

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigIncrements | PRIMARY KEY |
| stockable_id, stockable_type | morphs | Polymorphic |
| reference_id, reference_type | nullableMorphs | Polymorphic |
| quantity | integer | NOT NULL |
| old_quantity | integer | default 0 |
| event | string(75) | nullable |
| description | text | nullable |
| inventory_id | unsignedBigInteger | FK → inventories |
| user_id | unsignedBigInteger | nullable, FK → users |

---

### 7. Product Variants Table

```php
Schema::create('product_variants', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('sku')->unique();
    $table->string('barcode')->nullable();
    $table->string('name');
    $table->integer('price_amount')->nullable();
    $table->integer('cost_amount')->nullable();
    $table->integer('weight')->nullable();
    $table->string('weight_unit')->nullable();
    $table->integer('height')->nullable();
    $table->integer('width')->nullable();
    $table->integer('depth')->nullable();
    $table->string('dimension_unit')->nullable();
    $table->integer('quantity')->default(0);
    $table->boolean('requires_shipping')->default(true);
    $table->boolean('is_visible')->default(true);

    $table->foreignId('product_id')->constrained('products');
});
```

---

### 8. Prices Table

```php
Schema::create('prices', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->decimal('amount', 20, 2);
    $table->string('currency_code');

    $table->morphs('priceable');
});
```

---

### 9. Attributes Table

```php
Schema::create('attributes', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('name');
    $table->string('slug')->unique();
    $table->string('type')->nullable();
    $table->longText('description')->nullable();
    $table->boolean('filterable')->default(false);
    $table->boolean('searchable')->default(false);
    $table->boolean('is_enabled')->default(false);
    $table->unsignedSmallInteger('position')->default(0);
});

// Pivot: attribute_product
Schema::create('attribute_product', function (Blueprint $table) {
    $table->foreignId('attribute_id')->constrained('attributes');
    $table->foreignId('product_id')->constrained('products');
    $table->string('value')->nullable();
});
```

---

### 10. Channels Table

```php
Schema::create('channels', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('name');
    $table->string('slug')->unique();
    $table->string('description')->nullable();
    $table->boolean('is_default')->default(false);
    $table->boolean('is_enabled')->default(false);
});
```

---

### 11. Discounts Table

```php
Schema::create('discounts', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('code')->unique();
    $table->string('type');
    $table->decimal('value', 10, 2)->nullable();
    $table->string('minimum_requirement')->nullable();
    $table->decimal('minimum_amount', 10, 2)->nullable();
    $table->boolean('applies_to')->default(false);
    $table->json('products')->nullable();
    $table->json('collections')->nullable();
    $table->integer('usage_limit')->nullable();
    $table->integer('usage_count')->default(0);
    $table->boolean('is_enabled')->default(false);
    $table->timestampTz('start_at')->nullable();
    $table->timestampTz('end_at')->nullable();

    $table->foreignId('zone_id')->nullable()->constrained('zones');
});
```

---

### 12. Reviews Table

```php
Schema::create('reviews', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('title');
    $table->text('content')->nullable();
    $table->decimal('rating', 2, 1);
    $table->boolean('recommended')->default(false);
    $table->string('status')->default('pending');
    $table->boolean('is_enabled')->default(false);

    $table->foreignId('product_id')->constrained('products');
    $table->foreignId('customer_id')->constrained('users');
});
```

---

### 13. Order Items Table

```php
Schema::create('order_items', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->integer('quantity');
    $table->decimal('unit_price_amount', 20, 2);
    $table->decimal('total_amount', 20, 2);
    $table->string('product_type')->nullable();
    $table->string('status')->default('pending');

    $table->foreignId('order_id')->constrained('orders');
    $table->foreignId('product_id')->nullable()->constrained('products');
});
```

---

### 14. Carriers Table

```php
Schema::create('carriers', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('name');
    $table->string('code')->unique();
    $table->string('description')->nullable();
    $table->string('logo')->nullable();
    $table->integer('position')->default(0);
    $table->boolean('is_enabled')->default(false);
    $table->boolean('is_tracking')->default(false);

    $table->string('driver')->nullable();
});
```

---

### 15. Zones Table

```php
Schema::create('zones', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('name');
    $table->string('description')->nullable();
    $table->string('type')->nullable();
    $table->jsonb('metadata')->nullable();
    $table->boolean('is_enabled')->default(false);
});
```

---

### 16. Tax System Tables

**tax_providers:**
```php
$table->string('name');
$table->string('logo')->nullable();
$table->string('driver');
$table->json('config');
$table->boolean('is_enabled')->default(false);
```

**tax_zones:**
```php
$table->string('name');
$table->json('countries');
$table->json('states');
$table->json('cities');
$table->boolean('is_active')->default(false);
```

**tax_rates:**
```php
$table->string('name');
$table->decimal('rate', 10, 4);
$table->boolean('is_active')->default(false);
```

---

### 17. Suppliers Table

```php
Schema::create('suppliers', function (Blueprint $table) {
    $this->addCommonFields($table);

    $table->string('name');
    $table->string('email')->nullable();
    $table->string('phone')->nullable();
    $table->string('website')->nullable();
    $table->text('notes')->nullable();
    $table->boolean('is_enabled')->default(false);
});
```

---

## Helper Methods Used

The `Shopper\Core\Helpers\Migration` base class provides:

- `addCommonFields($table, $withSoftDeletes = false)` - Adds id, timestamps, soft deletes, creator_id
- `addSeoFields($table)` - Adds meta_title, meta_description, seo_title, seo_description
- `addShippingFields($table)` - Adds shipping-related fields
- `addForeignKey($table, $column, $referenceTable)` - Creates foreign key
- `getTableName($name)` - Returns prefixed table name

---

## Table Relationships Summary

```
users
  ├── orders (customer)
  ├── orders (creator)
  ├── user_addresses
  ├── inventory_histories
  └── reviews

products
  ├── categories
  ├── brands
  ├── collections
  ├── product_variants
  ├── attributes (pivot)
  ├── prices
  ├── reviews
  └── suppliers

orders
  ├── order_items
  ├── order_shippings
  ├── order_addresses
  ├── order_refunds
  └── order_tax_lines

inventories
  └── inventory_histories

zones
  └── carrier_options

channels
discounts (with zones)
```

---

## Path to Raw Files

All migration files are located at:
```
https://github.com/shopperlabs/shopper/tree/2.x/packages/core/database/migrations
```