<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AdminAdController;
use App\Http\Controllers\Admin\AdminAnnouncementController;
use App\Http\Controllers\Admin\AdminBadgeController;
use App\Http\Controllers\Admin\AdminBusinessController;
use App\Http\Controllers\Admin\AdminDonationController;
use App\Http\Controllers\Admin\AdminGroupController;
use App\Http\Controllers\Admin\AdminBannerController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCityController;
use App\Http\Controllers\Admin\AdminListingController;
use App\Http\Controllers\Admin\AdminHeroSlideController;
use App\Http\Controllers\Admin\AdminPageEditorController;
use App\Http\Controllers\Admin\AdminStaticPageController;
use App\Http\Controllers\Admin\AdminOnboardingQuestionController;
use App\Http\Controllers\Admin\AdminOtpController;
use App\Http\Controllers\Admin\AdminThemeController;
use App\Http\Controllers\Admin\AdminPushController;
use App\Http\Controllers\Admin\AdminPwaController;
use App\Http\Controllers\Admin\AdminSignupSettingController;
use App\Http\Controllers\Admin\AdminSplashController;
use App\Http\Controllers\PinAuthController;
use App\Http\Controllers\WebAuthnController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminSmtpController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdSlotController;
use App\Http\Controllers\Admin\AdvertiserController;
use App\Http\Controllers\Admin\CommunityAdController;
use App\Http\Controllers\Admin\AdminMaintenanceController;
use App\Http\Controllers\Admin\AdminLogoController;
use App\Http\Controllers\Admin\AdminDataController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Api\AdTrackingController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SellerProfileController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/welcome', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/categories', [PageController::class, 'categories'])->name('categories');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/help', [PageController::class, 'help'])->name('help');
Route::get('/offline', [PageController::class, 'offline'])->name('offline');
Route::get('/page/{slug}', [PageController::class, 'showPage'])->name('page.show');
Route::get('/donate', [DonationController::class, 'show'])->name('donations.show');
Route::post('/donate/confirm', [DonationController::class, 'confirm'])->name('donations.confirm');

// Listings (public)
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
Route::get('/listings/{listing:slug}', [ListingController::class, 'show'])->name('listings.show');
Route::get('/api/categories/{category}/subcategories', [ListingController::class, 'subcategories'])->name('api.subcategories');

// Seller profile (public)
Route::get('/seller/{user}', [SellerProfileController::class, 'show'])->name('seller.show');

// Community Announcements (public)
Route::get('/news', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/news/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Community Businesses (public index)
Route::get('/businesses', [BusinessController::class, 'index'])->name('businesses.index');

// Business CRUD — registered BEFORE /{slug} wildcard to prevent route conflict
Route::middleware('auth')->group(function () {
    Route::get('/businesses/create', [BusinessController::class, 'create'])->name('businesses.create');
    Route::post('/businesses', [BusinessController::class, 'store'])->name('businesses.store');
    Route::get('/businesses/{business}/edit', [BusinessController::class, 'edit'])->name('businesses.edit');
    Route::put('/businesses/{business}', [BusinessController::class, 'update'])->name('businesses.update');
    Route::delete('/businesses/{business}', [BusinessController::class, 'destroy'])->name('businesses.destroy');
});

// Public business profile (slug — must come AFTER specific paths above)
Route::get('/businesses/{business:slug}', [BusinessController::class, 'show'])->name('businesses.show');

// Community Groups (public)
Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
Route::get('/groups/{group:slug}', [GroupController::class, 'show'])->name('groups.show');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:otp-initiation');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:otp-initiation');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email')->middleware('throttle:otp-initiation');
    Route::get('/reset-password/{token?}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// OTP verification
Route::get('/otp', [OtpController::class, 'show'])->name('otp.show');
Route::post('/otp', [OtpController::class, 'verify'])->name('otp.verify')->middleware('throttle:otp-verify');
Route::post('/otp/resend', [OtpController::class, 'resend'])->name('otp.resend')->middleware('throttle:otp-resend');

// Cultural onboarding verification (auth + NOT yet onboarding-gated so user can reach it)
Route::middleware('auth')->group(function () {
    Route::get('/onboarding/culture',  [OnboardingController::class, 'show'])->name('onboarding.culture');
    Route::post('/onboarding/culture', [OnboardingController::class, 'verify'])->name('onboarding.verify')->middleware('throttle:6,1');
});

// Authenticated user (onboarding gate applied)
Route::middleware(['auth', 'onboarding'])->group(function () {
    // Listings management
    Route::get('/sell', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/sell', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing:slug}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing:slug}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing:slug}', [ListingController::class, 'destroy'])->name('listings.destroy');
    Route::patch('/listings/{listing:slug}/sold', [ListingController::class, 'markSold'])->name('listings.sold');
    Route::patch('/listings/{listing:slug}/active', [ListingController::class, 'markActive'])->name('listings.active');

    // Favorites
    Route::post('/favorites/{listing}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Inquiries
    Route::post('/listings/{listing}/inquiry', [InquiryController::class, 'store'])->name('inquiries.store');
    Route::patch('/inquiries/{inquiry}/read', [InquiryController::class, 'markRead'])->name('inquiries.read');

    // Reports
    Route::post('/listings/{listing}/report', [ReportController::class, 'store'])->name('reports.store');

    // Account
    Route::prefix('account')->name('account.')->group(function () {
        Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
        Route::get('/listings', [AccountController::class, 'listings'])->name('listings');
        Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
        Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update')->middleware('throttle:otp-initiation');
        Route::post('/verification/email', [AccountController::class, 'sendEmailVerification'])->name('verification.email')->middleware('throttle:otp-initiation');
        Route::post('/verification/phone', [AccountController::class, 'sendPhoneVerification'])->name('verification.phone')->middleware('throttle:otp-initiation');
        Route::get('/favorites', [AccountController::class, 'favorites'])->name('favorites');
        Route::get('/inquiries', [AccountController::class, 'inquiries'])->name('inquiries');
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
        Route::get('/notifications/preferences', [NotificationController::class, 'preferences'])->name('notifications.preferences');
        Route::put('/notifications/preferences', [NotificationController::class, 'updatePreferences'])->name('notifications.preferences.update');
        Route::get('/notifications/summary', [NotificationController::class, 'summary'])->name('notifications.summary');
        Route::get('/notifications/push/payload', [NotificationController::class, 'payload'])->name('notifications.push.payload');
        Route::post('/notifications/push/subscribe', [NotificationController::class, 'subscribe'])->name('notifications.subscribe');
        Route::post('/notifications/push/unsubscribe', [NotificationController::class, 'unsubscribe'])->name('notifications.unsubscribe');
        Route::match(['post', 'patch'], '/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
        Route::patch('/notifications/{notification}/archive', [NotificationController::class, 'archive'])->name('notifications.archive');
        Route::patch('/notifications/{notification}/restore', [NotificationController::class, 'restore'])->name('notifications.restore');
        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::patch('/notifications/clear', [NotificationController::class, 'clear'])->name('notifications.clear');
        Route::get('/badges', [AccountController::class, 'badges'])->name('badges');
        Route::post('/badges/request', [AccountController::class, 'requestBadge'])->name('badges.request');
        Route::get('/settings', [AccountController::class, 'settings'])->name('settings');
        Route::put('/settings/password', [AccountController::class, 'updatePassword'])->name('password.update')->middleware('throttle:otp-initiation');
        Route::get('/businesses', [BusinessController::class, 'myBusinesses'])->name('businesses');

        // Security (PIN + Biometric)
        Route::get('/security', [PinAuthController::class, 'show'])->name('security');
        Route::post('/security/pin/setup', [PinAuthController::class, 'setup'])->name('pin.setup');
        Route::post('/security/pin/disable', [PinAuthController::class, 'disable'])->name('pin.disable');
    });

    // PIN verify API (called from pin-auth.js — no onboarding gate needed)
    Route::post('/api/pin/verify', [PinAuthController::class, 'verify'])->name('pin.verify')->middleware('throttle:10,1');

    // WebAuthn API
    Route::post('/api/webauthn/register-challenge', [WebAuthnController::class, 'registerChallenge'])->name('webauthn.register-challenge');
    Route::post('/api/webauthn/register',            [WebAuthnController::class, 'register'])->name('webauthn.register');
    Route::post('/api/webauthn/auth-challenge',      [WebAuthnController::class, 'authChallenge'])->name('webauthn.challenge');
    Route::post('/api/webauthn/authenticate',        [WebAuthnController::class, 'authenticate'])->name('webauthn.authenticate');
    Route::delete('/api/webauthn/{webAuthnCredential}', [WebAuthnController::class, 'removeCredential'])->name('webauthn.remove');

});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::get('/listings', [AdminListingController::class, 'index'])->name('listings.index');
    Route::get('/listings/{listing}/edit', [AdminListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [AdminListingController::class, 'update'])->name('listings.update');
    Route::patch('/listings/{listing}/approve', [AdminListingController::class, 'approve'])->name('listings.approve');
    Route::patch('/listings/{listing}/reject', [AdminListingController::class, 'reject'])->name('listings.reject');
    Route::patch('/listings/{listing}/featured', [AdminListingController::class, 'toggleFeatured'])->name('listings.featured');
    Route::patch('/listings/{listing}/promoted', [AdminListingController::class, 'togglePromoted'])->name('listings.promoted');
    Route::delete('/listings/{listing}', [AdminListingController::class, 'destroy'])->name('listings.destroy');
    Route::post('/listings/{listing}/images', [AdminListingController::class, 'uploadImage'])->name('listings.images.upload');
    Route::delete('/listings/{listing}/images/{image}', [AdminListingController::class, 'deleteImage'])->name('listings.images.delete');
    Route::patch('/listings/{listing}/images/{image}/cover', [AdminListingController::class, 'setCoverImage'])->name('listings.images.cover');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggleActive'])->name('users.toggle');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/badges', [AdminUserController::class, 'grantBadge'])->name('users.grant-badge');
    Route::delete('/users/{user}/badges/{badge}', [AdminUserController::class, 'revokeBadge'])->name('users.revoke-badge');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::patch('/categories/{category}/toggle', [AdminCategoryController::class, 'toggleActive'])->name('categories.toggle');
    Route::patch('/categories/{category}/toggle-service', [AdminCategoryController::class, 'toggleService'])->name('categories.toggle-service');
    Route::post('/categories/{category}/seed-subcategories', [AdminCategoryController::class, 'seedServiceSubcategories'])->name('categories.seed-subcategories');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/cities', [AdminCityController::class, 'index'])->name('cities.index');
    Route::post('/cities', [AdminCityController::class, 'store'])->name('cities.store');
    Route::put('/cities/{city}', [AdminCityController::class, 'update'])->name('cities.update');
    Route::patch('/cities/{city}/toggle', [AdminCityController::class, 'toggleActive'])->name('cities.toggle');
    Route::delete('/cities/{city}', [AdminCityController::class, 'destroy'])->name('cities.destroy');

    Route::get('/announcements', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AdminAnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}/edit', [AdminAnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AdminAnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');
    Route::patch('/announcements/{announcement}/toggle-active', [AdminAnnouncementController::class, 'toggleActive'])->name('announcements.toggle-active');
    Route::patch('/announcements/{announcement}/toggle-pinned', [AdminAnnouncementController::class, 'togglePinned'])->name('announcements.toggle-pinned');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::patch('/reports/{report}/resolve', [AdminReportController::class, 'resolve'])->name('reports.resolve');
    Route::patch('/reports/{report}/dismiss', [AdminReportController::class, 'dismiss'])->name('reports.dismiss');

    Route::get('/banners', [AdminBannerController::class, 'index'])->name('banners.index');
    Route::post('/banners', [AdminBannerController::class, 'store'])->name('banners.store');
    Route::put('/banners/{banner}', [AdminBannerController::class, 'update'])->name('banners.update');
    Route::patch('/banners/{banner}/toggle', [AdminBannerController::class, 'toggleActive'])->name('banners.toggle');
    Route::delete('/banners/{banner}', [AdminBannerController::class, 'destroy'])->name('banners.destroy');

    Route::get('/ads', [AdminAdController::class, 'index'])->name('ads.index');
    Route::put('/ads/settings', [AdminAdController::class, 'updateSettings'])->name('ads.settings');
    Route::post('/ads', [AdminAdController::class, 'store'])->name('ads.store');
    Route::put('/ads/{placement}', [AdminAdController::class, 'update'])->name('ads.update');
    Route::patch('/ads/{placement}/toggle', [AdminAdController::class, 'toggleActive'])->name('ads.toggle');
    Route::delete('/ads/{placement}', [AdminAdController::class, 'destroy'])->name('ads.destroy');

    Route::get('/smtp',             [AdminSmtpController::class, 'index'])->name('smtp.index');
    Route::put('/smtp',             [AdminSmtpController::class, 'update'])->name('smtp.update');
    Route::post('/smtp/test',       [AdminSmtpController::class, 'sendTest'])->name('smtp.test');
    Route::post('/smtp/reset',      [AdminSmtpController::class, 'reset'])->name('smtp.reset');
    Route::post('/smtp/preset',     [AdminSmtpController::class, 'applyPreset'])->name('smtp.preset');
    Route::get('/smtp/logs',        [AdminSmtpController::class, 'logs'])->name('smtp.logs');
    Route::post('/smtp/clear-logs',     [AdminSmtpController::class, 'clearLogs'])->name('smtp.clear-logs');
    Route::post('/smtp/logs/{log}/retry', [AdminSmtpController::class, 'retryLog'])->name('smtp.retry-log');

    Route::get('/otp', [AdminOtpController::class, 'index'])->name('otp.index');
    Route::put('/otp', [AdminOtpController::class, 'update'])->name('otp.update');
    Route::post('/otp/reset', [AdminOtpController::class, 'reset'])->name('otp.reset');

    // Theme & Colours
    Route::get('/theme',        [AdminThemeController::class, 'index'])->name('theme.index');
    Route::put('/theme',        [AdminThemeController::class, 'update'])->name('theme.update');
    Route::post('/theme/reset', [AdminThemeController::class, 'reset'])->name('theme.reset');
    Route::post('/theme/preset',[AdminThemeController::class, 'preset'])->name('theme.preset');

    // Signup & Onboarding Settings
    Route::get('/signup-settings', [AdminSignupSettingController::class, 'index'])->name('signup-settings.index');
    Route::put('/signup-settings', [AdminSignupSettingController::class, 'update'])->name('signup-settings.update');
    Route::resource('onboarding-questions', AdminOnboardingQuestionController::class);

    // Community Ads Management
    Route::resource('advertisers', AdvertiserController::class);
    Route::resource('community-ads', CommunityAdController::class);
    Route::get('/community-ads/from-business/{business}', [CommunityAdController::class, 'createFromBusiness'])->name('community-ads.from-business');
    Route::get('/community-ads/{communityAd}/preview', [CommunityAdController::class, 'preview'])->name('community-ads.preview');
    Route::patch('/community-ads/{communityAd}/status', [CommunityAdController::class, 'updateStatus'])->name('community-ads.status');
    Route::resource('ad-slots', AdSlotController::class);

    // Businesses
    Route::get('/businesses', [AdminBusinessController::class, 'index'])->name('businesses.index');
    Route::get('/businesses/{business}/edit', [AdminBusinessController::class, 'edit'])->name('businesses.edit');
    Route::put('/businesses/{business}', [AdminBusinessController::class, 'update'])->name('businesses.update');
    Route::patch('/businesses/{business}/status', [AdminBusinessController::class, 'updateStatus'])->name('businesses.status');
    Route::patch('/businesses/{business}/toggle-featured', [AdminBusinessController::class, 'toggleFeatured'])->name('businesses.toggle-featured');
    Route::patch('/businesses/{business}/toggle-verified', [AdminBusinessController::class, 'toggleVerified'])->name('businesses.toggle-verified');
    Route::delete('/businesses/{business}', [AdminBusinessController::class, 'destroy'])->name('businesses.destroy');
    Route::get('/businesses/categories', [AdminBusinessController::class, 'categories'])->name('businesses.categories');
    Route::post('/businesses/categories/seed', [AdminBusinessController::class, 'seedCategories'])->name('businesses.seed-categories');
    Route::post('/businesses/categories', [AdminBusinessController::class, 'storeCategory'])->name('businesses.store-category');
    Route::delete('/businesses/categories/{category}', [AdminBusinessController::class, 'destroyCategory'])->name('businesses.destroy-category');
    Route::get('/businesses/badges', [AdminBusinessController::class, 'badgeAssignment'])->name('businesses.badges');
    Route::post('/businesses/{business}/badges', [AdminBusinessController::class, 'grantBadge'])->name('businesses.grant-badge');
    Route::delete('/businesses/{business}/badges/{badge}', [AdminBusinessController::class, 'revokeBadge'])->name('businesses.revoke-badge');

    // Groups
    Route::get('/groups', [AdminGroupController::class, 'index'])->name('groups.index');
    Route::get('/groups/create', [AdminGroupController::class, 'create'])->name('groups.create');
    Route::post('/groups', [AdminGroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/{group}/edit', [AdminGroupController::class, 'edit'])->name('groups.edit');
    Route::put('/groups/{group}', [AdminGroupController::class, 'update'])->name('groups.update');
    Route::delete('/groups/{group}', [AdminGroupController::class, 'destroy'])->name('groups.destroy');
    Route::patch('/groups/{group}/toggle-status', [AdminGroupController::class, 'toggleStatus'])->name('groups.toggle-status');
    Route::get('/groups/categories', [AdminGroupController::class, 'categories'])->name('groups.categories');
    Route::post('/groups/categories/seed', [AdminGroupController::class, 'seedCategories'])->name('groups.seed-categories');
    Route::post('/groups/categories', [AdminGroupController::class, 'storeCategory'])->name('groups.store-category');
    Route::delete('/groups/categories/{category}', [AdminGroupController::class, 'destroyCategory'])->name('groups.destroy-category');

    // Hero Slides
    Route::get('/hero-slides', [AdminHeroSlideController::class, 'index'])->name('hero-slides.index');
    Route::post('/hero-slides', [AdminHeroSlideController::class, 'store'])->name('hero-slides.store');
    Route::put('/hero-slides/{heroSlide}', [AdminHeroSlideController::class, 'update'])->name('hero-slides.update');
    Route::delete('/hero-slides/{heroSlide}', [AdminHeroSlideController::class, 'destroy'])->name('hero-slides.destroy');
    Route::post('/hero-slides/reorder', [AdminHeroSlideController::class, 'reorder'])->name('hero-slides.reorder');

    // Static Pages
    Route::get('/pages', [AdminStaticPageController::class, 'index'])->name('pages.index');
    Route::get('/pages/create', [AdminStaticPageController::class, 'create'])->name('pages.create');
    Route::post('/pages', [AdminStaticPageController::class, 'store'])->name('pages.store');
    Route::get('/pages/{page}/edit', [AdminStaticPageController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{page}', [AdminStaticPageController::class, 'update'])->name('pages.update');
    Route::delete('/pages/{page}', [AdminStaticPageController::class, 'destroy'])->name('pages.destroy');

    // Page Editor
    Route::get('/page-editor', [AdminPageEditorController::class, 'index'])->name('page-editor.index');
    Route::post('/page-editor/save-draft', [AdminPageEditorController::class, 'saveDraft'])->name('page-editor.save-draft');
    Route::post('/page-editor/publish', [AdminPageEditorController::class, 'publish'])->name('page-editor.publish');
    Route::post('/page-editor/upload-image', [AdminPageEditorController::class, 'uploadImage'])->name('page-editor.upload-image');
    Route::post('/page-editor/remove-image', [AdminPageEditorController::class, 'removeImage'])->name('page-editor.remove-image');
    Route::post('/page-editor/seed', [AdminPageEditorController::class, 'seed'])->name('page-editor.seed');
    Route::post('/page-editor/add-block', [AdminPageEditorController::class, 'addBlock'])->name('page-editor.add-block');
    Route::get('/page-editor/{content}/history', [AdminPageEditorController::class, 'history'])->name('page-editor.history');
    Route::post('/page-editor/{content}/rollback', [AdminPageEditorController::class, 'rollback'])->name('page-editor.rollback');
    Route::post('/page-editor/{content}/reset', [AdminPageEditorController::class, 'resetToDefault'])->name('page-editor.reset');
    Route::delete('/page-editor/{content}', [AdminPageEditorController::class, 'destroyBlock'])->name('page-editor.destroy-block');
    Route::get('/page-editor/preview', [AdminPageEditorController::class, 'preview'])->name('page-editor.preview');

    // Badges
    Route::get('/badges', [AdminBadgeController::class, 'index'])->name('badges.index');
    Route::get('/badges/create', [AdminBadgeController::class, 'create'])->name('badges.create');
    Route::post('/badges', [AdminBadgeController::class, 'store'])->name('badges.store');
    Route::post('/badges/seed', [AdminBadgeController::class, 'seed'])->name('badges.seed');
    Route::get('/badges/{badge}/edit', [AdminBadgeController::class, 'edit'])->name('badges.edit');
    Route::put('/badges/{badge}', [AdminBadgeController::class, 'update'])->name('badges.update');
    Route::patch('/badges/{badge}/toggle-active', [AdminBadgeController::class, 'toggleActive'])->name('badges.toggle-active');
    Route::delete('/badges/{badge}', [AdminBadgeController::class, 'destroy'])->name('badges.destroy');
    Route::get('/badges/users', [AdminBadgeController::class, 'users'])->name('badges.users');
    Route::post('/badges/users/{user}/grant', [AdminBadgeController::class, 'grant'])->name('badges.grant');
    Route::delete('/badges/users/{user}/{badge}', [AdminBadgeController::class, 'revoke'])->name('badges.revoke');
    Route::get('/badges/requests', [AdminBadgeController::class, 'requests'])->name('badges.requests');
    Route::patch('/badges/requests/{user}/{badge}/approve', [AdminBadgeController::class, 'approveRequest'])->name('badges.approve-request');
    Route::patch('/badges/requests/{user}/{badge}/reject', [AdminBadgeController::class, 'rejectRequest'])->name('badges.reject-request');

    // PWA Manager
    // Splash Builder (standalone — redirects to PWA Manager splash tab)
    Route::get('/splash',                             fn() => redirect()->route('admin.pwa.index', ['#tab-splash']))->name('splash.builder');
    Route::post('/splash',                            [AdminSplashController::class, 'store'])->name('splash.store');
    Route::put('/splash/{splashConfig}',              [AdminSplashController::class, 'update'])->name('splash.update');
    Route::delete('/splash/{splashConfig}',           [AdminSplashController::class, 'destroy'])->name('splash.destroy');
    Route::post('/splash/{splashConfig}/activate',    [AdminSplashController::class, 'activate'])->name('splash.activate');
    Route::post('/splash/deactivate',                 [AdminSplashController::class, 'deactivate'])->name('splash.deactivate');
    Route::post('/splash/template',                   [AdminSplashController::class, 'fromTemplate'])->name('splash.template');
    Route::post('/splash/upload-asset',               [AdminSplashController::class, 'uploadAsset'])->name('splash.upload-asset');
    Route::get('/splash/pwa-data',                    [AdminSplashController::class, 'pwaData'])->name('splash.pwa-data');

    Route::get('/pwa', [AdminPwaController::class, 'index'])->name('pwa.index');
    Route::put('/pwa', [AdminPwaController::class, 'update'])->name('pwa.update');
    Route::post('/pwa/regenerate', [AdminPwaController::class, 'regenerate'])->name('pwa.regenerate');
    Route::post('/pwa/reset', [AdminPwaController::class, 'reset'])->name('pwa.reset');
    Route::post('/pwa/upload-icon', [AdminPwaController::class, 'uploadIcon'])->name('pwa.upload-icon');

    // Donations
    Route::get('/donations', [AdminDonationController::class, 'index'])->name('donations.index');
    Route::put('/donations', [AdminDonationController::class, 'update'])->name('donations.update');
    Route::post('/donations/reset', [AdminDonationController::class, 'reset'])->name('donations.reset');

    // Logo Management
    Route::get('/logo', [AdminLogoController::class, 'index'])->name('logo.index');
    Route::post('/logo/upload', [AdminLogoController::class, 'upload'])->name('logo.upload');
    Route::post('/logo/remove', [AdminLogoController::class, 'remove'])->name('logo.remove');

    // Data (records) Export / Import
    Route::get('/data', [AdminDataController::class, 'index'])->name('data.index');
    Route::post('/data/export', [AdminDataController::class, 'export'])->name('data.export');
    Route::post('/data/preview', [AdminDataController::class, 'preview'])->name('data.preview');
    Route::post('/data/import', [AdminDataController::class, 'import'])->name('data.import');

    // Database Export / Import
    Route::post('/import-db', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'sql_file' => ['required', 'file', 'mimes:sql,txt', 'max:262144'],
        ]);

        $file      = $request->file('sql_file');
        $tmpPath   = $file->getRealPath();
        $env       = config('database.connections.mysql');
        $host      = $env['host'];
        $port      = $env['port'] ?? 3306;
        $db        = $env['database'];
        $user      = $env['username'];
        $pass      = $env['password'];
        $mysql     = '/Applications/XAMPP/xamppfiles/bin/mysql';

        $passPart = $pass ? '--password=' . escapeshellarg($pass) : '';
        $cmd = sprintf(
            '%s --host=%s --port=%s --user=%s %s %s < %s 2>&1',
            escapeshellarg($mysql),
            escapeshellarg($host),
            escapeshellarg((string) $port),
            escapeshellarg($user),
            $passPart,
            escapeshellarg($db),
            escapeshellarg($tmpPath)
        );

        exec($cmd, $output, $code);

        if ($code !== 0) {
            return response()->json([
                'success' => false,
                'error'   => implode(' ', array_slice($output, 0, 3)),
            ], 500);
        }

        $tables = (int) shell_exec(
            'grep -c "^-- Table structure" ' . escapeshellarg($tmpPath)
        );

        \App\Models\PwaSetting::flushCache();

        return response()->json([
            'success' => true,
            'tables'  => $tables,
            'file'    => $file->getClientOriginalName(),
        ]);
    })->name('import-db');

    Route::post('/export-db', function () {
        $env   = config('database.connections.mysql');
        $host  = $env['host'];
        $port  = $env['port'] ?? 3306;
        $db    = $env['database'];
        $user  = $env['username'];
        $pass  = $env['password'];
        $out   = base_path('southapp_export.sql');
        $mysqldump = '/Applications/XAMPP/xamppfiles/bin/mysqldump';
        $cmd = sprintf(
            '%s --host=%s --port=%s --user=%s %s --no-tablespaces --single-transaction --add-drop-table %s > %s 2>&1',
            escapeshellarg($mysqldump),
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($user),
            $pass ? '--password=' . escapeshellarg($pass) : '',
            escapeshellarg($db),
            escapeshellarg($out)
        );
        exec($cmd, $output, $code);
        if ($code !== 0) {
            return response()->json(['success' => false, 'error' => implode('\n', $output)], 500);
        }
        $lines = (int) shell_exec('wc -l < ' . escapeshellarg($out));
        $tables = (int) shell_exec('grep -c "^-- Table structure" ' . escapeshellarg($out));
        return response()->json(['success' => true, 'tables' => $tables, 'lines' => $lines, 'file' => 'southapp_export.sql']);
    })->name('export-db');

    // Maintenance Mode
    Route::get('/maintenance', [AdminMaintenanceController::class, 'index'])->name('maintenance.index');
    Route::put('/maintenance', [AdminMaintenanceController::class, 'update'])->name('maintenance.update');
    Route::post('/maintenance/toggle', [AdminMaintenanceController::class, 'toggle'])->name('maintenance.toggle');
    Route::get('/maintenance/preview', [AdminMaintenanceController::class, 'preview'])->name('maintenance.preview');

    // Push Notification Manager
    Route::get('/push', [AdminPushController::class, 'index'])->name('push.index');
    Route::post('/push/broadcast', [AdminPushController::class, 'broadcast'])->name('push.broadcast');
    Route::post('/push/test', [AdminPushController::class, 'test'])->name('push.test');
    Route::post('/push/cleanup', [AdminPushController::class, 'cleanup'])->name('push.cleanup');
    Route::post('/push/regenerate-keys', [AdminPushController::class, 'regenerateVapidKeys'])->name('push.regenerate-keys');
    Route::delete('/push/{subscription}', [AdminPushController::class, 'deleteSubscription'])->name('push.delete');
});

// API Routes for Ad Tracking
Route::post('/api/ads/{ad}/impression', [AdTrackingController::class, 'impression'])->name('api.ads.impression');
Route::post('/api/ads/{ad}/click', [AdTrackingController::class, 'click'])->name('api.ads.click');
