<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\PricesController;
use App\Http\Controllers\ServiceAreasController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\FaqsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\PestController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\PageBuilderController;

// Override MoonShine edit action to redirect to page builder (HIGH PRIORITY)
Route::get('/admin/resource/page-resource/form-page/{id}', [App\Http\Controllers\Admin\CustomPageController::class, 'edit'])
    ->name('admin.page-resource.form-page');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Main Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
// Builder Sandbox (safe test page)
Route::get('/builder-sandbox', function () {
    return view('pages.builder-sandbox');
})->name('builder.sandbox');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/services', [ServicesController::class, 'index'])->name('services');
Route::get('/prices', [PricesController::class, 'index'])->name('prices');
Route::get('/service-areas', [ServiceAreasController::class, 'index'])->name('service-areas');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/faqs', [FaqsController::class, 'index'])->name('faqs');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/referral', [ReferralController::class, 'index'])->name('referral');
Route::post('/referral', [ReferralController::class, 'store'])->name('referral.store');

// Authentication
Route::get('/customer-auth', [CustomerAuthController::class, 'showLoginForm'])->name('customer.auth');
Route::post('/customer-login', [CustomerAuthController::class, 'login'])->name('customer.login');
Route::post('/customer-register', [CustomerAuthController::class, 'register'])->name('customer.register');
Route::get('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

// Customer Dashboard (Protected Routes)
Route::middleware(['auth'])->group(function () {
    Route::get('/customer-dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');
});

// Pest Control Services
Route::prefix('pest')->group(function () {
    Route::get('/ants', [PestController::class, 'ants'])->name('pest.ants');
    Route::get('/ant-control', [PestController::class, 'antControl'])->name('pest.ant-control');
    Route::get('/bed-bugs', [PestController::class, 'bedBugs'])->name('pest.bed-bugs');
    Route::get('/bed-bug-control', [PestController::class, 'bedBugControl'])->name('pest.bed-bug-control');
    Route::get('/mosquitoes', [PestController::class, 'mosquitoes'])->name('pest.mosquitoes');
    Route::get('/mosquito-control', [PestController::class, 'mosquitoControl'])->name('pest.mosquito-control');
    Route::get('/rodents', [PestController::class, 'rodents'])->name('pest.rodents');
    Route::get('/rodent-control', [PestController::class, 'rodentControl'])->name('pest.rodent-control');
    Route::get('/spiders', [PestController::class, 'spiders'])->name('pest.spiders');
    Route::get('/spider-control', [PestController::class, 'spiderControl'])->name('pest.spider-control');
    Route::get('/termites', [PestController::class, 'termites'])->name('pest.termites');
    Route::get('/termite-control', [PestController::class, 'termiteControl'])->name('pest.termite-control');
    Route::get('/wasps', [PestController::class, 'wasps'])->name('pest.wasps');
    Route::get('/wasp-control', [PestController::class, 'waspControl'])->name('pest.wasp-control');
});

// Blog Posts
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Checkout Pages
Route::get('/bronze-checkout', [CheckoutController::class, 'bronze'])->name('checkout.bronze');
Route::get('/silver-checkout', [CheckoutController::class, 'silver'])->name('checkout.silver');
Route::get('/gold-checkout', [CheckoutController::class, 'gold'])->name('checkout.gold');
Route::get('/platinum-checkout', [CheckoutController::class, 'platinum'])->name('checkout.platinum');

// Admin Dashboard - Redirect old admin dashboard to new custom dashboard
Route::get('/admin-login', [PageController::class, 'adminLogin'])->name('admin.login');
Route::get('/admin-dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('admin.dashboard.old');

    // Page Builder (Admin) - Legacy routes for compatibility
    Route::prefix('admin/page-builder')->group(function () {
        Route::get('/', [PageBuilderController::class, 'pageBuilderIndex'])->name('admin.page-builder.index');
        Route::get('/{id}', [PageBuilderController::class, 'show'])->name('admin.page-builder.legacy');
        Route::get('/sandbox/new', [PageBuilderController::class, 'sandbox'])->name('admin.page-builder.sandbox.legacy');
        Route::post('/save/{id?}', [PageBuilderController::class, 'save'])->name('admin.pages.save');
        Route::post('/preview', [PageBuilderController::class, 'preview'])->name('admin.pages.preview');
        Route::get('/load/{id}', [PageBuilderController::class, 'load'])->name('admin.page-builder.load');
        Route::post('/publish/{id}', [PageBuilderController::class, 'publish'])->name('admin.page-builder.publish');
    });

// Livewire Admin Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Livewire Dashboard
    Route::get('/dashboard', \App\Livewire\AdminDashboard::class)->name('dashboard');
    
    // Livewire Pages Management
    Route::get('/pages', \App\Livewire\PagesManagement::class)->name('pages.index');
    Route::get('/pages/create', function() {
        return redirect()->route('admin.page-builder', 'sandbox/new');
    })->name('pages.create');
    
    // Livewire Page Builder
    Route::get('/page-builder/{pageId?}', \App\Livewire\PageBuilder::class)->name('page-builder');
    
});

// Enhanced Page Builder with Drag & Drop (temporarily without auth for testing)
Route::get('/page-builder-enhanced/{pageId?}', function($pageId = 'sandbox') {
    $page = $pageId === 'sandbox' ? (object)[
        'id' => 'sandbox',
        'slug' => 'builder-sandbox',
        'title' => 'Builder Sandbox',
        'content' => ''
    ] : \App\Models\Page::findOrFail($pageId);

    $pages = class_exists(\App\Models\Page::class)
        ? \App\Models\Page::select('id','title','slug')->orderBy('title')->get()
        : collect([$page]);

    return view('admin.page-builder-enhanced', compact('page','pages'));
})->name('page-builder-enhanced');

// Redirect MoonShine dashboard to our custom dashboard
Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
});

// Redirect MoonShine index route to our custom dashboard
Route::get('/admin/index', function () {
    return redirect()->route('admin.dashboard');
});

// Settings page
Route::get('/admin/settings', function () {
    return view('admin.settings');
})->name('admin.settings');


// Redirect MoonShine update action to page builder
Route::post('/admin/resource/page-resource/crud/{id}', function ($id) {
    return redirect()->route('admin.page-builder', $id);
})->name('admin.page-resource.crud');

// Static Pages
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-of-use', [PageController::class, 'termsOfUse'])->name('terms-of-use');
Route::get('/sitemap', [PageController::class, 'sitemap'])->name('sitemap');

// 404 Page
Route::fallback(function () {
    return view('pages.404');
});