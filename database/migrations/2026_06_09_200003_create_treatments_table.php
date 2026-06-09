<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('spa'); // termal, kur, spa, masaj
            $table->string('icon')->nullable(); // heroicon name
            $table->string('short_description')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('price')->nullable(); // TRY, nullable for "included" services
            $table->unsignedSmallInteger('duration_min')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};
