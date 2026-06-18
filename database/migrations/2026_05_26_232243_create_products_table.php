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
            $table->string('product_name')->nullable();
            
            // আধুনিক ফরেন কি রিলেশনশিপ
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
            
            $table->string('product_code')->nullable();
            $table->string('product_garage')->nullable();
            
            // ডিফল্ট মান হিসেবে স্ট্রিং এর বদলে নম্বর ব্যবহার
            $table->double('product_store')->default(0);
            $table->date('buying_date')->nullable(); // নাল-এবল করা নিরাপদ
            $table->date('expire_date')->nullable(); // নাল-এবল করা নিরাপদ
            
            $table->double('buying_price')->default(0);
            $table->double('selling_price')->default(0);
            $table->string('product_image')->nullable();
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
