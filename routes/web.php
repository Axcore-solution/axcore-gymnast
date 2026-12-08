<?php

use App\Http\Controllers\AccountingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\SignupController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DefaulterController;
use App\Http\Controllers\DemoRequestController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MemberCardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrganizationSettingsController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\VerifyController;
use App\Http\Controllers\WaiverController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'))->name('home');

Route::post('/demo-requests', [DemoRequestController::class, 'store'])
    ->name('demo-requests.store')
    ->middleware('throttle:10,1,demo');

// Membership card QR codes point here
Route::get('/v/{token}', [VerifyController::class, 'show'])->name('verify')->middleware('throttle:60,1,verify');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1,login');
    Route::get('/signup', [SignupController::class, 'show'])->name('signup');
    Route::get('/register', fn () => redirect()->route('signup'));
    Route::post('/signup', [SignupController::class, 'store'])->name('signup.store')->middleware(['throttle:5,1,signup', 'throttle:20,60,signuph']);
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->name('password.email')->middleware('throttle:5,1,forgot');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update')->middleware('throttle:10,1,reset');
});
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Help & support: outside the subscription check, so an ended trial can still reach us.
Route::middleware(['auth', 'tenant', 'share.tenant'])->group(fn () => \Axcore\CoreSaas\Support\SupportRoutes::register());

Route::middleware(['auth', 'tenant', 'share.tenant', 'subscription.active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');

    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])->name('billing.subscribe');
    Route::post('/billing/cancel', [BillingController::class, 'cancel'])->name('billing.cancel');
    Route::get('/billing/paypal/return', [BillingController::class, 'returnFromPaypal'])->name('billing.paypal.return');
    Route::get('/billing/paypal/cancel', [BillingController::class, 'cancelFromPaypal'])->name('billing.paypal.cancel');

    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::whereNumber('member')->group(function () {
        Route::get('/members/{member}', [MemberController::class, 'show'])->name('members.show');
        Route::post('/members/{member}/record-payment', [MemberController::class, 'recordPaymentAction'])->name('members.record-payment');
        Route::post('/members/{member}/cancel', [MemberController::class, 'cancel'])->name('members.cancel');
        Route::post('/members/{member}/reactivate', [MemberController::class, 'reactivate'])->name('members.reactivate');
        Route::get('/members/{member}/waiver', [WaiverController::class, 'show'])->name('members.waiver');
        Route::get('/members/{member}/card', [MemberCardController::class, 'show'])->name('members.card');
        Route::get('/members/{member}/card.pdf', [MemberCardController::class, 'pdf'])->name('members.card.pdf');
    });

    Route::resource('packages', PackageController::class)->except(['show'])->whereNumber('package');

    Route::whereNumber('instructor')->group(function () {
        Route::get('/instructors', [InstructorController::class, 'index'])->name('instructors.index');
        Route::get('/instructors/create', [InstructorController::class, 'create'])->name('instructors.create');
        Route::post('/instructors', [InstructorController::class, 'store'])->name('instructors.store');
        Route::get('/instructors/{instructor}/edit', [InstructorController::class, 'edit'])->name('instructors.edit');
        Route::put('/instructors/{instructor}', [InstructorController::class, 'update'])->name('instructors.update');
        Route::delete('/instructors/{instructor}', [InstructorController::class, 'destroy'])->name('instructors.destroy');
        Route::post('/instructors/{instructor}/record-pay', [InstructorController::class, 'recordPay'])->name('instructors.record-pay');
    });

    Route::get('/accounting', [AccountingController::class, 'index'])->name('accounting.index');
    Route::post('/accounting/expenses', [AccountingController::class, 'storeExpense'])->name('accounting.expenses.store');
    Route::get('/accounting/report', [AccountingController::class, 'report'])->name('accounting.report');

    Route::get('/defaulters', [DefaulterController::class, 'index'])->name('defaulters.index');

    Route::get('/invoices/{transaction}', [InvoiceController::class, 'show'])->name('invoices.show')->whereNumber('transaction');

    Route::get('/export/{dataset}', ExportController::class)->name('export')->whereIn('dataset', ExportController::DATASETS);

    Route::get('/settings', [OrganizationSettingsController::class, 'edit'])->name('settings.edit');
    Route::get('/settings/language/{code}', [OrganizationSettingsController::class, 'language'])->name('settings.language');
    Route::put('/settings', [OrganizationSettingsController::class, 'update'])->name('settings.update');
});
