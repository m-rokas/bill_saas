<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // free, pro, business
            $table->string('name');
            $table->decimal('price', 8, 2)->default(0);
            $table->string('billing_period')->default('monthly'); // monthly, yearly
            $table->integer('invoice_limit')->nullable(); // null = unlimited
            $table->boolean('pdf_export')->default(true);
            $table->boolean('client_portal')->default(false);
            $table->boolean('custom_branding')->default(false);
            $table->boolean('api_access')->default(false);
            $table->boolean('email_reminders')->default(true);
            $table->text('features')->nullable(); // JSON array of feature descriptions
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Insert default plans
        DB::table('subscription_plans')->insert([
            [
                'slug' => 'free',
                'name' => 'Nemokamas',
                'price' => 0,
                'billing_period' => 'monthly',
                'invoice_limit' => 3,
                'pdf_export' => true,
                'client_portal' => false,
                'custom_branding' => false,
                'api_access' => false,
                'email_reminders' => true,
                'features' => json_encode(['3 sąskaitos per mėnesį', 'PDF eksportas', 'Neriboti klientai']),
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'pro',
                'name' => 'Pro',
                'price' => 9,
                'billing_period' => 'monthly',
                'invoice_limit' => null,
                'pdf_export' => true,
                'client_portal' => true,
                'custom_branding' => false,
                'api_access' => false,
                'email_reminders' => true,
                'features' => json_encode(['Neribotai sąskaitų', 'Kliento portalas', 'El. pašto priminimai']),
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'business',
                'name' => 'Business',
                'price' => 29,
                'billing_period' => 'monthly',
                'invoice_limit' => null,
                'pdf_export' => true,
                'client_portal' => true,
                'custom_branding' => true,
                'api_access' => true,
                'email_reminders' => true,
                'features' => json_encode(['Viskas iš Pro', 'Custom branding', 'API prieiga', 'Prioritetinė pagalba']),
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
