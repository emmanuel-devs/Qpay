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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('QPAY FINTECH');
            $table->string('contact_email')->default('support@qpay.com');
            $table->string('contact_phone')->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->boolean('maintenance_mode')->default(false);
            $table->string('system_mode')->default('PRODUCTION');
            $table->timestamps();
        });

        // Insert default settings
        \DB::table('settings')->insert([
            'site_name' => 'QPAY FINTECH',
            'contact_email' => 'support@qpay.com',
            'contact_phone' => '+1 (555) 000-1122',
            'maintenance_mode' => false,
            'system_mode' => 'PRODUCTION',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
