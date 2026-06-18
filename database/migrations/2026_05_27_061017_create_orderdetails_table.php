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
        Schema::create('orderdetails', function (Blueprint $table) {
            $table->id();
            
            // আধুনিক ও নিরাপদ ফরেন কি রিলেশনশিপ
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            
            $table->integer('quantity')->default(1); // ডিফল্ট ১ পিস ধরা ভালো
            
            // হিসাব-নিকাশের জন্য double ব্যবহার (ডিফল্ট ০ সহ)
            $table->double('unitcost')->default(0);
            $table->double('total')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orderdetails');
    }
};
