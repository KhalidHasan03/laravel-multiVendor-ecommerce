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
            $table->id();
            $table->string('product_name'); 
            $table->longText('description')->nullable();
            $table->string('sku')->unique();

            $table->unsignedBigInteger('seller_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('subcategory_id');
            $table->unsignedBigInteger('store_id');
            
            $table->decimal('regular_price', 8, 2);
            $table->decimal('discounted_price', 8, 2)->nullable();
            $table->decimal('tax_rate', 5, 2)->default(0.00);
            $table->integer('stock_quantity')->default(0);
            $table->enum('stock_status', ['In Stock', 'Out of Stock'])->default('In Stock');
            $table->string('slug')->unique();
            $table->boolean('visibility')->default(true);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->enum('status', ['Draft', 'Published'])->default('Draft');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('seller_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('subcategory_id')->references('id')->on('subcategories')->onDelete('cascade');
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table){
            $table->dropForeign(['seller_id']);
            $table->dropForeign(['category_id']);
            $table->dropForeign(['subcategory_id']);
            $table->dropForeign(['store_id']);
        });

        Schema::dropIfExists('products');
    }
};
