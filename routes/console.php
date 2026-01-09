<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Send invoice payment reminders daily at 9 AM
Schedule::command('invoices:send-reminders')
    ->dailyAt('09:00')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/reminders.log'));

// Check for overdue invoices every hour
Schedule::call(function () {
    \App\Models\Invoice::where('status', 'sent')
        ->where('due_date', '<', now())
        ->update(['status' => 'overdue']);
})->hourly()->name('check-overdue-invoices');

// Reset monthly invoice count for free users on 1st of each month
Schedule::call(function () {
    \App\Models\User::where('subscription_plan', 'free')
        ->update(['invoice_count' => 0]);
})->monthlyOn(1, '00:00')->name('reset-free-invoice-count');

// Clean old contact messages (older than 90 days)
Schedule::call(function () {
    \App\Models\ContactMessage::where('created_at', '<', now()->subDays(90))
        ->where('is_read', true)
        ->delete();
})->weekly()->name('clean-old-messages');
