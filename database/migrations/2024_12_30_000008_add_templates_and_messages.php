<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('pdf_template')->default('modern')->after('notes');
            $table->timestamp('last_reminder_at')->nullable()->after('pdf_template');
        });

        Schema::table('proposals', function (Blueprint $table) {
            $table->string('pdf_template')->default('modern')->after('notes');
        });

        // Contact messages table
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['pdf_template', 'last_reminder_at']);
        });

        Schema::table('proposals', function (Blueprint $table) {
            $table->dropColumn('pdf_template');
        });

        Schema::dropIfExists('contact_messages');
    }
};
