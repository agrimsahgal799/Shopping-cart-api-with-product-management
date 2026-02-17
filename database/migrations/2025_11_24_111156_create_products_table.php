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
        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('sku')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price', 8, 2);
            $table->enum('quantity_status',['no', 'yes'])->default('no');
            $table->integer('stock_quantity')->default(0);
            $table->enum('is_active',['yes', 'no'])->default('yes');
            $table->enum('discount_status',['yes', 'no'])->default('no');
            $table->enum('discount_type',['fixed', 'percentage'])->nullable();
            $table->decimal('discount_value', 8, 2)->nullable();
            $table->timestamps();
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
