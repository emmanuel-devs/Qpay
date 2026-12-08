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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('card_name')->default('Virtual Card');
            $table->string('card_number');
            $table->string('expiry');
            $table->string('cvv');
            $table->string('type')->default('VISA'); // VISA, MASTERCARD
            $table->enum('status', ['ACTIVE', 'BLOCKED', 'PENDING'])->default('ACTIVE');
            $table->boolean('tap_to_pay')->default(true);
            $table->boolean('atm_use')->default(true);
            $table->boolean('online_shopping')->default(true);
            $table->decimal('spending_limit', 15, 2)->default(5000.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
