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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // নাম অবশ্যই লাগবে, nullable বাদ দেওয়া হয়েছে
            $table->string('email')->unique()->nullable(); // ইমেইল ইউনিক করা হয়েছে
            $table->string('phone'); // ফোন নম্বর অবশ্যই লাগবে, nullable বাদ দেওয়া হয়েছে
            
            $table->string('address')->nullable();
            $table->string('shopname')->nullable();
            $table->string('type')->nullable(); // যেমন: Wholesaler, Distributor ইত্যাদি
            
            // ব্যাংক অ্যাকাউন্ট ডিটেইলস
            $table->string('account_holder')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            
            $table->string('city')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
