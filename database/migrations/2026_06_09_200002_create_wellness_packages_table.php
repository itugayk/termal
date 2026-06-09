<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wellness_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('yenilenme'); // detoks, romatizma, yenilenme, ...
            $table->string('short_description')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('price'); // total package price in TRY
            $table->unsignedSmallInteger('duration_nights')->default(3);
            $table->json('includes')->nullable(); // list of included treatments/services
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wellness_packages');
    }
};
