<?php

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
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('order_type')->default('normal');
            $table->string('status')->default('pending');
            $table->string('payment_status')->default('unpaid');

            $table->decimal('delivery_fee', 8, 2)->default(0);
            $table->decimal('total_amount', 8, 2)->default(0);

            $table->date('pickup_date')->nullable();
            $table->date('delivery_date')->nullable();
            $table->text('delivery_address')->nullable(); // snapshot at order time

            $table->text('notes')->nullable();
            $table->timestamps();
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
