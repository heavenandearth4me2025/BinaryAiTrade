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
        if(!Schema::hasTable('loan_activations')){
            Schema::create('loan_activations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id');
                $table->string('affiliate_code')->unique()->nullable();
                $table->string('status')->default('pending');
                $table->boolean('paid_activation_fee')->default(false);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_activations');
    }
};
