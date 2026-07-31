<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CatalogProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CreditApplicationController;
use App\Http\Controllers\CreditContinuationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VeriffWebhookController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\PlatformSettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WhatsappConnectionController;
use Illuminate\Support\Facades\Route;

// Route::view en lugar de un closure para que `route:cache` funcione en produccion.
Route::view('/', 'welcome')->name('welcome');

// Public: Lead form submission (no auth required)
Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');

// Public: Credit application form via token
Route::get('/solicitud/{token}', [CreditApplicationController::class, 'publicForm'])->name('credits.public-form');
Route::post('/solicitud/{token}/step', [CreditApplicationController::class, 'publicFormStep'])->name('credits.public-step');
Route::post('/solicitud/{token}/send-otp', [CreditApplicationController::class, 'sendOtp'])->name('credits.send-otp');
Route::post('/solicitud/{token}/verify-otp', [CreditApplicationController::class, 'verifyOtp'])->name('credits.verify-otp');
Route::post('/solicitud/{token}/check-whatsapp', [CreditApplicationController::class, 'checkWhatsapp'])->name('credits.check-whatsapp');

// Webhook: Veriff identity verification
Route::post('/webhooks/veriff', [VeriffWebhookController::class, 'handle'])->name('webhooks.veriff');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin only: Companies
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('companies', CompanyController::class)->except(['show', 'destroy']);
        Route::patch('companies/{company}/toggle-status', [CompanyController::class, 'toggleStatus'])->name('companies.toggle-status');

        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Roles & Permissions
        Route::resource('roles', RoleController::class)->except(['show']);
        Route::resource('permissions', PermissionController::class)->except(['show']);

        // Platform Settings
        Route::get('settings', [PlatformSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [PlatformSettingController::class, 'update'])->name('settings.update');

        // WhatsApp connection (Evolution API)
        Route::get('whatsapp', [WhatsappConnectionController::class, 'edit'])->name('whatsapp.edit');
        Route::put('whatsapp', [WhatsappConnectionController::class, 'update'])->name('whatsapp.update');
        Route::get('whatsapp/status', [WhatsappConnectionController::class, 'status'])->name('whatsapp.status');
        Route::get('whatsapp/qr', [WhatsappConnectionController::class, 'qr'])->name('whatsapp.qr');
        Route::post('whatsapp/test', [WhatsappConnectionController::class, 'test'])->name('whatsapp.test');
        Route::post('whatsapp/disconnect', [WhatsappConnectionController::class, 'disconnect'])->name('whatsapp.disconnect');

        // Leads / Prospectos
        Route::get('leads', [LeadController::class, 'index'])->name('leads.index');
        Route::patch('leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('leads.update-status');
    });

    // Admin + Admin Empresa: Branches
    Route::middleware('role:admin|administrador_empresa')->group(function () {
        Route::resource('branches', BranchController::class)->except(['show', 'destroy']);
        Route::patch('branches/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])->name('branches.toggle-status');
    });

    // Admin + Admin Empresa: Catalog (asesor can view)
    Route::middleware('role:admin|administrador_empresa|asesor')->group(function () {
        Route::get('catalog', [CatalogProductController::class, 'index'])->name('catalog.index');
    });
    Route::middleware('role:admin|administrador_empresa')->group(function () {
        Route::get('catalog/create', [CatalogProductController::class, 'create'])->name('catalog.create');
        Route::post('catalog', [CatalogProductController::class, 'store'])->name('catalog.store');
        Route::get('catalog/{catalog_product}/edit', [CatalogProductController::class, 'edit'])->name('catalog.edit');
        Route::put('catalog/{catalog_product}', [CatalogProductController::class, 'update'])->name('catalog.update');
        Route::patch('catalog/{catalog_product}/toggle-status', [CatalogProductController::class, 'toggleStatus'])->name('catalog.toggle-status');

        // Product Categories
        Route::resource('categories', ProductCategoryController::class)->except(['show', 'destroy']);
        Route::patch('categories/{category}/toggle-status', [ProductCategoryController::class, 'toggleStatus'])->name('categories.toggle-status');

        // Brands
        Route::resource('brands', BrandController::class)->except(['show', 'destroy']);
        Route::patch('brands/{brand}/toggle-status', [BrandController::class, 'toggleStatus'])->name('brands.toggle-status');
    });

    // All roles: Clients
    Route::middleware('role:admin|administrador_empresa|asesor')->group(function () {
        Route::resource('clients', ClientController::class)->except(['show', 'destroy']);
    });

    // All roles: Credit Applications
    Route::middleware('role:admin|administrador_empresa|asesor')->group(function () {
        Route::get('credits', [CreditApplicationController::class, 'index'])->name('credits.index');
        Route::get('credits/create', [CreditApplicationController::class, 'create'])->name('credits.create');
        Route::post('credits/generate', [CreditApplicationController::class, 'generateDraft'])->name('credits.generate-draft');
        Route::post('credits', [CreditApplicationController::class, 'store'])->name('credits.store');
        Route::get('credits/{credit}', [CreditApplicationController::class, 'show'])->name('credits.show');
        Route::patch('credits/{credit}/status', [CreditApplicationController::class, 'updateStatus'])->name('credits.update-status');

        // Credit continuation flow
        Route::get('credits/{credit}/continue', [CreditContinuationController::class, 'show'])->name('credits.continue');
        Route::post('credits/{credit}/continue/step', [CreditContinuationController::class, 'processStep'])->name('credits.continue.step');
        Route::post('credits/{credit}/continue/calculate', [CreditContinuationController::class, 'calculateTerms'])->name('credits.continue.calculate');
        Route::get('credits/{credit}/continue/veriff-status', [CreditContinuationController::class, 'checkVeriffStatus'])->name('credits.continue.veriff-status');
        Route::post('credits/{credit}/continue/simulate-veriff', [CreditContinuationController::class, 'simulateVeriffApproval'])->name('credits.continue.simulate-veriff');
        Route::post('credits/{credit}/continue/send-contract-otp', [CreditContinuationController::class, 'sendContractOtp'])->name('credits.continue.send-contract-otp');
        Route::post('credits/{credit}/continue/verify-contract-otp', [CreditContinuationController::class, 'verifyContractOtp'])->name('credits.continue.verify-contract-otp');
    });
});

require __DIR__.'/auth.php';
