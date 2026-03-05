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
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('business_name');
            $table->string('business_email')->unique();
            $table->string('business_phone')->unique();
            $table->decimal('tax_rate', 5, 2)->default(0.00);
            $table->string('currency_code', 3)->default('USD');
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
