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
        Schema::dropIfExists('products');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title_ar');
            $table->string('title_en');
            $table->text('description_ar')->nullable();
            $table->longText('description_en')->nullable();
            $table->longText('price');
            $table->float('discount');
            $table->integer('quantity')->default(10);
            $table->json('categories');
            $table->enum('status', ['inactive', 'active'])->default('inactive');
            $table->foreignId('user_id')->constrained();
            $table->timestamps(); // created_at , updated_at
        });
    }
};
