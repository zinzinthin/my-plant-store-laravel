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
            $table->string('slug')->unique();
            $table->json('name');
            $table->decimal('price', 15, 0);
            $table->json('description')->nullable(true);
            $table->json('detail')->nullable(true);
            $table->integer('in_stock');
            $table->boolean('pre_order')->default(false);
            $table->boolean('trending_now')->default(false);
            $table->boolean('status')->default(true);

            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('type_id')->constrained('types')->onDelete('cascade');
            $table->foreignId('lifespan_id')->constrained('lifespans')->onDelete('cascade');
            $table->foreignId('size_id')->constrained('sizes')->onDelete('cascade');
            
            $table->foreignId('collection_id')->nullable()->constrained('collections')->onDelete('cascade');            
            $table->foreignId('discount_id')->nullable()->constrained('discounts')->onDelete('cascade');

            $table->softDeletes();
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
