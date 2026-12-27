<?php

use App\Http\Controllers\Admin\AdminBillingController;
use App\Http\Controllers\Admin\AdminCompanyController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOperationsController;
use App\Http\Controllers\Admin\AdminProxyController;
use App\Http\Controllers\Admin\AdminSystemController;
use App\Http\Controllers\Admin\BillingCronController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Carrier\CarrierController;
use App\Http\Controllers\Carrier\CarrierListController;
use App\Http\Controllers\Carrier\CarrierSearchController;
use App\Http\Controllers\Carrier\ExportController;
use App\Http\Controllers\Company\BillingController;
use App\Http\Controllers\Company\CompanySettingsController;
use App\Http\Controllers\Company\DashboardController;
use App\Http\Controllers\Company\SupportTicketController;
use App\Http\Controllers\Company\TeamController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Website
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/features', [PublicController::class, 'features'])->name('features');
Route::get('/pricing', [PublicController::class, 'pricing'])->name('pricing');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::get('/terms', [PublicController::class, 'terms'])->name('terms');
Route::get('/privacy', [PublicController::class, 'privacy'])->name('privacy');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Email Verification
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.send');
});

// Company Workspace
Route::prefix('app')->name('company.')->middleware(['auth', 'company.access'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Carrier Search
    Route::middleware('company.permission:search')->group(function () {
        Route::get('/search', [CarrierSearchController::class, 'index'])->name('search');
        Route::get('/bulk-search', [CarrierSearchController::class, 'index'])->name('bulk-search');
        Route::post('/search', [CarrierSearchController::class, 'search'])->name('search.submit');
        Route::post('/search/bulk', [CarrierSearchController::class, 'bulkSearch'])->name('search.bulk');
        Route::post('/carriers/{carrier}/refresh', [CarrierSearchController::class, 'refresh'])->name('carriers.refresh');
        Route::get('/jobs/{job}/status', [CarrierSearchController::class, 'jobStatus'])->name('jobs.status');
    });

    // Carrier Database & Profiles
    Route::middleware('company.permission:view')->group(function () {
        Route::get('/carriers', [CarrierController::class, 'index'])->name('carriers.index');
        Route::get('/carriers/{carrier}', [CarrierController::class, 'show'])->name('carriers.show');
    });

    Route::middleware('company.permission:save')->group(function () {
        Route::post('/carriers/{carrier}/save', [CarrierController::class, 'save'])->name('carriers.save');
        Route::delete('/carriers/{carrier}', [CarrierController::class, 'destroy'])->name('carriers.destroy');
        Route::post('/carriers/{carrier}/notes', [CarrierController::class, 'storeNote'])->name('carriers.notes.store');
        Route::post('/carriers/{carrier}/add-to-list', [CarrierController::class, 'addToList'])->name('carriers.add-to-list');
    });

    // Custom Lists
    Route::middleware('company.permission:manage_lists')->group(function () {
        Route::get('/lists', [CarrierListController::class, 'index'])->name('lists.index');
        Route::post('/lists', [CarrierListController::class, 'store'])->name('lists.store');
        Route::get('/lists/{list}', [CarrierListController::class, 'show'])->name('lists.show');
        Route::delete('/lists/{list}', [CarrierListController::class, 'destroy'])->name('lists.destroy');
    });

    // Exports
    Route::middleware('company.permission:export')->group(function () {
        Route::get('/exports', [ExportController::class, 'index'])->name('exports.index');
        Route::post('/exports', [ExportController::class, 'store'])->name('exports.store');
        Route::get('/exports/{export}/download', [ExportController::class, 'download'])->name('exports.download');
    });

    // Scraping History & User Profile
    Route::get('/scraping-history', [CompanySettingsController::class, 'scrapingHistory'])->name('scraping-history');
    Route::get('/scraping-history/poll', [CompanySettingsController::class, 'scrapingHistoryPoll'])->name('scraping-history.poll');
    Route::post('/scraping-history/process-queue', [CompanySettingsController::class, 'processQueue'])->name('scraping-history.process');
    Route::get('/profile', [CompanySettingsController::class, 'profile'])->name('profile');
    Route::put('/profile', [CompanySettingsController::class, 'updateProfile'])->name('profile.update');
    Route::get('/notifications', [CompanySettingsController::class, 'notifications'])->name('notifications');
    Route::get('/activity-logs', [CompanySettingsController::class, 'activityLogs'])->name('activity-logs');
    Route::get('/support-tickets', [SupportTicketController::class, 'index'])->name('support-tickets.index');
    Route::post('/support-tickets', [SupportTicketController::class, 'store'])->name('support-tickets.store');
    Route::get('/support-tickets/{ticket}', [SupportTicketController::class, 'show'])->name('support-tickets.show');
    Route::post('/support-tickets/{ticket}/reply', [SupportTicketController::class, 'reply'])->name('support-tickets.reply');

    // Company Admin Only
    Route::middleware('company.permission:company_admin')->group(function () {
        Route::get('/team', [TeamController::class, 'index'])->name('team.index');
        Route::post('/team', [TeamController::class, 'store'])->name('team.store');
        Route::put('/team/{membership}', [TeamController::class, 'update'])->name('team.update');
        Route::delete('/team/{membership}', [TeamController::class, 'destroy'])->name('team.destroy');

        Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
        Route::get('/billing/invoices', [BillingController::class, 'invoices'])->name('billing.invoices.index');
        Route::get('/billing/usage', [BillingController::class, 'usage'])->name('billing.usage.index');
        Route::get('/billing/invoices/{invoice}', [BillingController::class, 'showInvoice'])->name('billing.invoices.show');
        Route::get('/billing/invoices/{invoice}/pdf', [BillingController::class, 'downloadPdf'])->name('billing.invoices.pdf');
        Route::put('/billing/spending-limit', [BillingController::class, 'updateSpendingLimit'])->name('billing.spending-limit');

        Route::get('/settings', [CompanySettingsController::class, 'settings'])->name('settings');
        Route::put('/settings', [CompanySettingsController::class, 'updateSettings'])->name('settings.update');
    });
});

// Super Admin Dashboard
Route::prefix('admin')->name('admin.')->middleware(['auth', 'super_admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [AdminSystemController::class, 'analytics'])->name('analytics');
    Route::get('/export', [AdminDashboardController::class, 'export'])->name('export');

    Route::get('/companies', [AdminCompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/export', [AdminCompanyController::class, 'export'])->name('companies.export');
    Route::get('/companies/{company}', [AdminCompanyController::class, 'show'])->name('companies.show');
    Route::post('/companies/{company}/suspend', [AdminCompanyController::class, 'suspend'])->name('companies.suspend');
    Route::post('/companies/{company}/activate', [AdminCompanyController::class, 'activate'])->name('companies.activate');
    Route::put('/companies/{company}/limits', [AdminCompanyController::class, 'updateLimits'])->name('companies.limits');
    Route::delete('/companies/{company}', [AdminCompanyController::class, 'destroy'])->name('companies.destroy');
    Route::get('/roles', [AdminSystemController::class, 'roles'])->name('roles');

    Route::get('/proxies', [AdminProxyController::class, 'index'])->name('proxies.index');
    Route::post('/proxies', [AdminProxyController::class, 'store'])->name('proxies.store');
    Route::put('/proxies/{proxy}', [AdminProxyController::class, 'update'])->name('proxies.update');
    Route::post('/proxies/{proxy}/test', [AdminProxyController::class, 'test'])->name('proxies.test');
    Route::delete('/proxies/{proxy}', [AdminProxyController::class, 'destroy'])->name('proxies.destroy');

    Route::get('/users', [AdminOperationsController::class, 'users'])->name('users.index');
    Route::get('/users/export', [AdminOperationsController::class, 'exportUsers'])->name('users.export');
    Route::post('/users/{user}/toggle-status', [AdminOperationsController::class, 'toggleUserStatus'])->name('users.toggle-status');
    Route::get('/carriers', [AdminOperationsController::class, 'carriers'])->name('carriers.index');
    Route::get('/carriers/export', [AdminOperationsController::class, 'exportCarriers'])->name('carriers.export');
    Route::get('/scraping-jobs', [AdminOperationsController::class, 'scrapingJobs'])->name('scraping-jobs');
    Route::get('/scraping-logs', [AdminOperationsController::class, 'scrapingLogs'])->name('scraping-logs');
    Route::get('/scraping-logs/export', [AdminOperationsController::class, 'exportScrapingLogs'])->name('scraping-logs.export');
    Route::get('/data-refresh', [AdminSystemController::class, 'dataRefresh'])->name('data-refresh');
    Route::post('/data-refresh/{carrier}', [AdminSystemController::class, 'triggerRefresh'])->name('data-refresh.trigger');
    Route::get('/monitoring', [AdminSystemController::class, 'monitoring'])->name('monitoring');
    Route::get('/notifications', [AdminSystemController::class, 'notifications'])->name('notifications');
    Route::put('/notifications/banner', [AdminSystemController::class, 'updateBanner'])->name('notifications.banner');
    Route::get('/support-tickets', [AdminSystemController::class, 'supportTickets'])->name('support-tickets.index');
    Route::get('/support-tickets/{ticket}', [AdminSystemController::class, 'showSupportTicket'])->name('support-tickets.show');
    Route::post('/support-tickets/{ticket}/reply', [AdminSystemController::class, 'replySupportTicket'])->name('support-tickets.reply');
    Route::get('/settings', [AdminOperationsController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminOperationsController::class, 'updateSettings'])->name('settings.update');
    Route::get('/audit-logs', [AdminOperationsController::class, 'auditLogs'])->name('audit-logs');
    Route::get('/audit-logs/export', [AdminOperationsController::class, 'exportAuditLogs'])->name('audit-logs.export');

    // Usage-Based Billing Management
    Route::get('/billing', [AdminBillingController::class, 'index'])->name('billing.index');
    Route::get('/billing/usage', [AdminBillingController::class, 'usageRecords'])->name('billing.usage.index');
    Route::get('/billing/invoices', [AdminBillingController::class, 'invoices'])->name('billing.invoices.index');
    Route::get('/billing/payments', [AdminBillingController::class, 'payments'])->name('billing.payments.index');
    Route::get('/billing/settings', [AdminBillingController::class, 'settings'])->name('billing.settings.index');
    Route::put('/billing/settings', [AdminBillingController::class, 'updateSettings'])->name('billing.settings.update');
    Route::post('/billing/generate-invoices', [AdminBillingController::class, 'generateInvoices'])->name('billing.generate-invoices');
    Route::get('/billing/export', [AdminBillingController::class, 'export'])->name('billing.export');
    Route::get('/billing/companies/{company}', [AdminBillingController::class, 'showCompany'])->name('billing.companies.show');
    Route::put('/billing/companies/{company}/limits', [AdminBillingController::class, 'updateCompanyLimits'])->name('billing.companies.limits');
    Route::post('/billing/companies/{company}/suspend', [AdminBillingController::class, 'suspendCompanyBilling'])->name('billing.companies.suspend');
    Route::post('/billing/companies/{company}/activate', [AdminBillingController::class, 'activateCompanyBilling'])->name('billing.companies.activate');
    Route::post('/billing/companies/{company}/adjustments', [AdminBillingController::class, 'recordAdjustment'])->name('billing.companies.adjustments');
    Route::get('/billing/invoices/{invoice}', [AdminBillingController::class, 'showInvoice'])->name('billing.invoices.show');
    Route::get('/billing/invoices/{invoice}/pdf', [AdminBillingController::class, 'downloadPdf'])->name('billing.invoices.pdf');
    Route::post('/billing/invoices/{invoice}/issue', [AdminBillingController::class, 'issueInvoice'])->name('billing.invoices.issue');
    Route::post('/billing/invoices/{invoice}/payments', [AdminBillingController::class, 'recordPayment'])->name('billing.invoices.payments');
});

// Authenticated Scheduled Billing Endpoint (for shared hosting external cron)
Route::post('/billing/cron/generate-invoices', [BillingCronController::class, 'generateInvoices'])
    ->name('billing.cron.generate');
