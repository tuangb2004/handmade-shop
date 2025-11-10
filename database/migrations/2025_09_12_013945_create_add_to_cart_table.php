<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('add_to_cart', function (Blueprint $table) {
            $table->id(); // id (bigint auto increment)
            $table->unsignedBigInteger('user_id');   // user_id
            $table->unsignedBigInteger('product_id'); // product_id
            $table->integer('quantity')->default(0); // quantity
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('add_to_cart');
    }
};
