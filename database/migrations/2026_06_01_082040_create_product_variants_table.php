<?php

use App\Enum\Dimension\Length;
use App\Enum\Dimension\Volume;
use App\Enum\Dimension\Weight;
use App\Models\Product;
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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Product::class)->constrained('products');
            $table->string('sku')->unique();
            $table->string('barcode')->nullable();
            $table->string('name');
            $table->integer('price_amount')->nullable();
            $table->integer('cost_amount')->nullable();
            $table->integer('quantity')->default(0);
            $table->boolean('allow_backorder')->default(false);
            $table->boolean('requires_shipping')->default(true);
            $table->boolean('is_visible')->default(true);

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
        Schema::dropIfExists('product_variants');
    }
};
