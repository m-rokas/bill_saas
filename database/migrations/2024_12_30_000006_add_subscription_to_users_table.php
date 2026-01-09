<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('subscription_plan', ['free', 'pro', 'business'])->default('free')->after('password');
            $table->integer('invoice_count')->default(0)->after('subscription_plan');
            $table->timestamp('subscription_ends_at')->nullable()->after('invoice_count');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['subscription_plan', 'invoice_count', 'subscription_ends_at']);
        });
    }
};
