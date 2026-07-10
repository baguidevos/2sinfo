<?php

use App\Enum\Dimension\Length;
use App\Enum\Dimension\Volume;
use App\Enum\Dimension\Weight;
use App\Models\Brand;
use App\Models\Supplier;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Brand::class)->nullable()->constrained('brands');
            $table->foreignIdFor(Supplier::class)->nullable()->constrained('suppliers');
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
            $table->boolean('allow_backorder')->default(false);
            $table->boolean('requires_shipping')->default(false);
            $table->dateTimeTz('published_at')->default(now());
            $table->string('seo_title', 120)->nullable();
            $table->string('seo_description', 160)->nullable();

            $table->text('summary')->nullable();

            $table->string('weight_unit')->default(Weight::KG());
            $table->decimal('weight_value', 10)->nullable()
                ->default(0.00)
                ->unsigned();
            $table->string('height_unit')->default(Length::CM());
            $table->decimal('height_value', 10)->nullable()
                ->default(0.00)
                ->unsigned();
            $table->string('width_unit')->default(Length::CM());
            $table->decimal('width_value', 10)->nullable()
                ->default(0.00)
                ->unsigned();
            $table->string('depth_unit')->default(Length::CM());
            $table->decimal('depth_value', 10)->nullable()
                ->default(0.00)
                ->unsigned();
            $table->string('volume_unit')->default(Volume::L());
            $table->decimal('volume_value', 10)->nullable()
                ->default(0.00)
                ->unsigned();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
