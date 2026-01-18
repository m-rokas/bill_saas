<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\Settings;
use App\Livewire\Clients\ClientList;
use App\Livewire\Clients\ClientForm;
use App\Livewire\Invoices\InvoiceList;
use App\Livewire\Invoices\InvoiceForm;
use App\Livewire\Invoices\InvoiceShow;
use App\Livewire\Proposals\ProposalList;
use App\Livewire\Proposals\ProposalForm;
use App\Livewire\Proposals\ProposalShow;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\Admin\AdminController;
use App\Livewire\Admin\UserList;
use App\Livewire\Admin\UserEdit;

// Landing page
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('landing');
})->name('home');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Password Reset
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Email Verification Routes
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (\Illuminate\Foundation\Auth\EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect()->route('dashboard')->with('message', 'El. paštas sėkmingai patvirtintas!');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (\Illuminate\Http\Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Patvirtinimo nuoroda išsiųsta!');
    })->middleware('throttle:6,1')->name('verification.send');
});

// Client Portal (public)
Route::get('/portal/invoice/{uuid}', [PortalController::class, 'showInvoice'])->name('portal.invoice');
Route::get('/portal/invoice/{uuid}/pdf', [PortalController::class, 'downloadPdf'])->name('portal.invoice.pdf');
Route::get('/portal/proposal/{uuid}', [PortalController::class, 'showProposal'])->name('portal.proposal');
Route::get('/portal/proposal/{uuid}/pdf', [PortalController::class, 'downloadProposalPdf'])->name('portal.proposal.pdf');

// Public Pages
Route::get('/privacy', fn() => view('pages.privacy'))->name('privacy');
Route::get('/terms', fn() => view('pages.terms'))->name('terms');
Route::get('/contact', App\Livewire\ContactForm::class)->name('contact');

// Protected routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // Clients
    Route::get('/clients', ClientList::class)->name('clients.index');
    Route::get('/clients/create', ClientForm::class)->name('clients.create');
    Route::get('/clients/{client}/edit', ClientForm::class)->name('clients.edit');

    // Invoices
    Route::get('/invoices', InvoiceList::class)->name('invoices.index');
    Route::get('/invoices/create', InvoiceForm::class)->name('invoices.create');
    Route::get('/invoices/{invoice}', InvoiceShow::class)->name('invoices.show');
    Route::get('/invoices/{invoice}/edit', InvoiceForm::class)->name('invoices.edit');

    // Proposals
    Route::get('/proposals', ProposalList::class)->name('proposals.index');
    Route::get('/proposals/create', ProposalForm::class)->name('proposals.create');
    Route::get('/proposals/{proposal}', ProposalShow::class)->name('proposals.show');
    Route::get('/proposals/{proposal}/edit', ProposalForm::class)->name('proposals.edit');

    // Tasks (CRM)
    Route::get('/tasks', App\Livewire\TaskList::class)->name('tasks.index');

    // Settings
    Route::get('/settings', Settings::class)->name('settings.index');

    // Admin Routes (only for admin users)
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/users', UserList::class)->name('users.index');
        Route::get('/users/{user}/edit', UserEdit::class)->name('users.edit');
        Route::get('/plans', App\Livewire\Admin\PlanList::class)->name('plans.index');
    });

    // Send Invoice Email
    Route::post('/invoices/{invoice}/send', [App\Http\Controllers\InvoiceController::class, 'sendEmail'])->name('invoices.send');

    // Subscription
    Route::get('/subscription/plans', [App\Http\Controllers\SubscriptionController::class, 'plans'])->name('subscription.plans');
    Route::get('/subscription/checkout/{plan}', [App\Http\Controllers\SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::get('/subscription/success', [App\Http\Controllers\SubscriptionController::class, 'success'])->name('subscription.success');
});

// Stripe Webhook (needs to be outside auth middleware, but maybe protected by signature)
Route::post('/stripe/webhook', [App\Http\Controllers\SubscriptionController::class, 'webhook'])->name('cashier.webhook');
