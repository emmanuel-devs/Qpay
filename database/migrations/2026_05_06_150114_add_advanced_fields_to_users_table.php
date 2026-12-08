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
            if (!Schema::hasColumn('users', 'is_active')) {
                $row->boolean('is_active')->default(true)->after('is_admin');
            }
            if (!Schema::hasColumn('users', 'is_verified')) {
                $row->boolean('is_verified')->default(false)->after('is_active');
            }
            if (!Schema::hasColumn('users', 'balance')) {
                $row->decimal('balance', 15, 2)->default(0.00)->after('is_verified');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $row) {
            $row->dropColumn(['is_active', 'is_verified', 'balance']);
        });
    }
};
