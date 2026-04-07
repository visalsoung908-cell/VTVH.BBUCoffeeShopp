<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'category')) {
                $table->enum('category', ['Hot Coffee', 'Mocha', 'Cafe'])->default('Hot Coffee')->after('description');
            }
            if (!Schema::hasColumn('products', 'ice_options')) {
                $table->json('ice_options')->nullable()->after('sugar_options');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['category', 'ice_options']);
        });
    }
};