<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('furniture_type');
            $table->text('description')->nullable();
            $table->json('dimensions')->nullable();
            $table->string('material')->nullable();
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->decimal('total_price', 10, 2)->nullable();
            $table->enum('status', ['pending', 'design', 'cutting', 'assembly', 'finishing', 'completed', 'delivered', 'cancelled'])->default('pending');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
