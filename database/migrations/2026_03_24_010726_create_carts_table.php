<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->enum('sugar_level', ['0%', '25%', '50%', '75%', '100%'])->default('50%');
            $table->enum('ice_option', ['with_ice', 'no_ice'])->default('with_ice');
            $table->decimal('price', 10, 2);
            $table->timestamps();
            
            // Add composite index for faster lookups
            $table->index(['user_id', 'product_id', 'sugar_level', 'ice_option']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};