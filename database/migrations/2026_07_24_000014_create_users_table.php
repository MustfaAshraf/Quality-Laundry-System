<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->unique()->nullable();
            $table->string('password');

            // Enums mapping
            $table->string('role')->default('customer');
            $table->string('driver_status')->nullable();

            // Subscription (Bag Wallet)
            $table->foreignId('active_package_id')->nullable()->constrained('packages')->nullOnDelete();
            $table->integer('bags_balance')->default(0);
            $table->date('package_expires_at')->nullable();

            $table->boolean('is_active')->default(true);
            $table->text('address')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
