<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway', 32)->nullable()->after('method');
            $table->string('external_order_id', 64)->nullable()->after('gateway');
            $table->string('external_payment_id', 64)->nullable()->after('external_order_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['gateway', 'external_order_id', 'external_payment_id']);
        });
    }
};
