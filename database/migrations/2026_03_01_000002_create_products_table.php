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
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category_slug')->default('sofas');
            $table->string('category_label')->default('Salas');
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('old_price', 10, 2)->nullable();
            $table->string('badge')->nullable();
            $table->decimal('rating', 3, 1)->default(5.0);
            $table->integer('reviews')->default(1);
            $table->string('image');
            $table->json('gallery')->nullable();
            $table->text('description')->nullable();
            $table->string('dimensions')->nullable();
            $table->text('materials')->nullable();
            $table->json('colors')->nullable();
            $table->json('variants')->nullable();
            $table->boolean('in_stock')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('order')->default(0);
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
