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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // আধুনিক ফরেন কি রিলেশনশিপ
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            
            $table->date('order_date'); // অর্ডার ডেট সাধারণত বাধ্যতামূলক হয়
            $table->enum('order_status', ['pending', 'complete'])->default('pending'); // ডিফল্ট পেন্ডিং
            $table->integer('total_products')->default(0);
            
            // হিসাব-নিকাশের জন্য double ব্যবহার (ডিফল্ট ০ সহ)
            $table->double('sub_total')->default(0);
            $table->double('vat')->default(0);
            $table->double('total')->default(0);
            $table->double('pay')->default(0);
            $table->double('due')->default(0);
            
            $table->string('invoice_no')->unique(); // ইনভয়েস নম্বর ইউনিক ও বাধ্যতামূলক হওয়া উচিত
            $table->string('payment_status')->nullable(); // যেমন: Hand Cash, Cheque, Card, Mobile Banking
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
