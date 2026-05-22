<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('address')->nullable()->after('profile_photo_path');
            $table->string('website', 2048)->nullable()->after('address');
            $table->json('influencer_platforms')->nullable()->after('website');
            $table->string('bank_name')->nullable()->after('influencer_platforms');
            $table->string('bank_account_number', 128)->nullable()->after('bank_name');
            $table->string('bank_account_name')->nullable()->after('bank_account_number');
            $table->string('bank_branch')->nullable()->after('bank_account_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'website',
                'influencer_platforms',
                'bank_name',
                'bank_account_number',
                'bank_account_name',
                'bank_branch',
            ]);
        });
    }
};
