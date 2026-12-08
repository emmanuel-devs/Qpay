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
        Schema::table('users', function (Blueprint $row) {
            $row->decimal('balance_eur', 15, 2)->default(0.00)->after('balance');
            $row->decimal('balance_gbp', 15, 2)->default(0.00)->after('balance_eur');
            $row->boolean('eur_active')->default(false)->after('balance_gbp');
            $row->boolean('gbp_active')->default(false)->after('eur_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $row) {
            $row->dropColumn(['balance_eur', 'balance_gbp', 'eur_active', 'gbp_active']);
        });
    }
};
