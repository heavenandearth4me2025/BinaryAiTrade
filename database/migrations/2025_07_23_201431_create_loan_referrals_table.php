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
        if(!Schema::hasTable('loan_referrals')){
            Schema::create('loan_referrals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('referrer_id');
                $table->foreignId('referred_id');
                $table->boolean('payment_completed')->default(false);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_referrals');
    }
};
