<?php

use App\Models\Customer;
use App\Models\Order;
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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 32);
            $table->integer('price_amount')->nullable();
            $table->string('status', 32);
            $table->string('currency_code');
            $table->text('notes')->nullable();
            $table->foreignIdFor(Order::class, 'parent_order_id')->nullable()->constrained('orders');
            // $table->foreignIdFor(\App\Models\PaymentMethod::class)->nullable()->constrained('payment_methods');
            // $table->foreignIdFor(\App\Models\Channel::class)->constrained('channels');
            $table->foreignIdFor(Customer::class, 'customer_id')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
