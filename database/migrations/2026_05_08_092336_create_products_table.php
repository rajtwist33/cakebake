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

            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('name');

            $table->string('slug')->unique();

            $table->longText('description')->nullable();

            $table->string('sku')->nullable()->unique();

            $table->decimal('base_price', 12, 2)->default(0);

            $table->decimal('discount_price', 12, 2)->nullable();

            $table->string('thumbnail')->nullable();

            $table->boolean('is_customizable')->default(false);

            $table->boolean('is_featured')->default(false);

            $table->boolean('is_active')->default(true);

            $table->integer('preparation_time')->nullable(); // in hours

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
