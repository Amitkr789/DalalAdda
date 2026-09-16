<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use App\Http\Controllers\Admin\BackupController; // top pe use statement add karo
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdsController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\KeywordController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\PhoneVerificationController;
use App\Http\Controllers\Admin\FooterSectionController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Mysearchlocation;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Admin\CategoryFormController;
use Twilio\Rest\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\BlogPublicController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\MobileVerificationController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\PaymentOrderController;

Route::get('/', [HomeController::class, 'home']);

Route::get('/login', [AuthController::class, 'login'])
    ->name('login')
    ->middleware('guest');
Route::get('/search', [HomeController::class, 'universalSearch'])->name('search.universal');
Route::get('/register', [AuthController::class, 'register'])
    ->middleware('guest');
Route::post('/register-user', [AuthController::class, 'regAction']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/resend-otp', [AuthController::class, 'resendOtp']);
Route::post('/login-user', [AuthController::class, 'loginAct']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/forget-password', [AuthController::class, 'forget']);
Route::get('/dashboard', [HomeController::class, 'Userdashboard'])
    ->middleware('auth');
Route::get('/dashboard/create-ads', [HomeController::class, 'CreateAds'])
    ->middleware('auth');
Route::post('/forgot-password-send-otp', [AuthController::class, 'forgotPasswordSendOtp']);

Route::post('/verify-forgot-otp', [AuthController::class, 'verifyForgotOtp']);

Route::post('/reset-password', [AuthController::class, 'resetPassword']);
// Route::post('/paypal/create', [PaypalController::class, 'createPayment']);
// Route::post('/paypal/capture', [PaypalController::class, 'capturePayment']);
Route::post('/submit-ad',[HomeController::class,'store']);
Route::get('/my-ads', [HomeController::class, 'myAds']);
Route::get('/singleAds', [HomeController::class, 'singleAds']);
Route::delete(
    '/delete-ad/{id}',
    [HomeController::class, 'deleteAd']
);
Route::post(
    '/update-ad',
    [HomeController::class, 'updateAd']
);
Route::get('/phpinfo', function () {
    phpinfo();
});
Route::post('/send-phone-otp', [HomeController::class, 'sendPhoneOtp']);

Route::post('/verify-phone-otp', [HomeController::class, 'verifyPhoneOtp']);
Route::get(
    '/ads/{filters?}',
    [HomeController::class, 'search']
)->where('filters', '.*');

Route::get('/ad/{slug}', [HomeController::class,'Profile']);

// Admin--------------------------------------------------------------------
Route::get(
    '/admin/login',
    [AdminAuthController::class,'login']
);

Route::post(
    '/admin/login',
    [AdminAuthController::class,'loginPost']
);

// Dashboard & logout — available to every logged-in admin, no module gate
Route::middleware('admin')->group(function(){

    Route::get(
        '/admin/dashboard',
        [AdminAuthController::class,'dashboard']
    );

    Route::get(
        '/admin/logout',
        [AdminAuthController::class,'logout']
    );

});

// ---------------------------------------------------------------- USERS
Route::prefix('admin')
->middleware(['admin', 'admin.permission:users'])
->group(function () {

    Route::get(
        '/users',
        [UserController::class, 'index']
    );

    Route::get(
        '/user/view/{id}',
        [UserController::class, 'view']
    );

    Route::delete(
        '/user/delete/{id}',
        [UserController::class, 'delete']
    );

    Route::post(
        '/user/block/{id}',
        [UserController::class, 'block']
    );

    Route::post(
        '/user/update/{id}',
        [UserController::class, 'updateUser']
    );

    Route::post(
        '/user/wallet/{id}',
        [UserController::class,'walletUpdate']
    );

    Route::post(
        '/users/bulk-delete',
        [UserController::class,'bulkDelete']
    );

    Route::post(
        '/users/bulk-block',
        [UserController::class,'bulkBlock']
    );

});

Route::post(
    '/upload-editor-image',
    [App\Http\Controllers\EditorController::class,'upload']
);

// ---------------------------------------------------------------- ADS

Route::prefix('admin')
->middleware(['admin', 'admin.permission:ads'])
->group(function(){

    // ── added ->name(...) so ads-edit.blade.php's back/cancel links work ──
    Route::get(
        '/ads',
        [AdsController::class,'index']
    )->name('admin.ads.index');

    Route::post(
        '/ads/status',
        [AdsController::class,'changeStatus']
    );

    Route::delete(
        '/ads/delete/{id}',
        [AdsController::class,'destroy']
    );

    Route::post('/ads/update/{id}', [AdsController::class, 'update'])->name('admin.ads.update');
    Route::post('/ads/star/{id}', [AdsController::class,'star']);
    Route::get('/images', [AdsController::class,'imagesview']);

    Route::post(
        '/ads/bulk-delete',
        [AdsController::class,'bulkDelete']
    );

    Route::post(
        '/ads/bulk-status',
        [AdsController::class,'bulkStatus']
    );

    Route::post(
        '/ads/bulk-homepage',
        [AdsController::class,'bulkHomepage']
    );

    // ══════════════════════════════════════════
    // NEW — only these two are actually new
    // ══════════════════════════════════════════

    // Admin "Edit Ad" page
    Route::get('/ads/edit/{id}', [AdsController::class,'edit'])->name('admin.ads.edit');

    // Single-ad accept / reject (separate from '/ads/status' above,
    // which controls Active/Blocked/Pending, not approval)
    Route::post('/ads/approval', [AdsController::class,'changeApproval']);

});

// ---------------------------------------------------------------- SUBSCRIPTIONS
Route::prefix('admin')
->middleware(['admin', 'admin.permission:subscriptions'])
->group(function(){

    Route::get(
        '/subscriptions',
        [SubscriptionController::class,'index']
    );

    Route::post(
        '/subscriptions/store',
        [SubscriptionController::class,'store']
    );

    Route::post(
        '/subscriptions/update/{id}',
        [SubscriptionController::class,'update']
    );

    Route::delete(
        '/subscriptions/delete/{id}',
        [SubscriptionController::class,'destroy']
    );

});

// Route::get(
//     '/make-payment/{amount}',
//     [PaymentController::class,'makePayment']
// )->middleware('auth');

// ---------------------------------------------------------------- CMS
Route::prefix('admin')
->middleware(['admin', 'admin.permission:cms'])
->group(function(){

    Route::get(
        '/cms',
        [CmsController::class,'index']
    );

    Route::get(
        '/cms/create',
        [CmsController::class,'create']
    );

    Route::post(
        '/cms/store',
        [CmsController::class,'store']
    );

    Route::get(
        '/cms/edit/{id}',
        [CmsController::class,'edit']
    );

    Route::post(
        '/cms/update/{id}',
        [CmsController::class,'update']
    );

    Route::delete(
        '/cms/delete/{id}',
        [CmsController::class,'destroy']
    );

    Route::post(
        '/ckeditor/upload',
        [CmsController::class,'ckeditorUpload']
    )->name('ckeditor.upload');

});

Route::get(
    'page/{slug}',
    [CmsController::class,'show']
);

Route::post(
    '/track-click',
    [HomeController::class,'trackClick']
);
Route::post(
    '/change-password',
    [HomeController::class,'changePassword']
)->middleware('auth');
Route::get('/profile-data', [HomeController::class, 'profileData']);
Route::post('/update-profile', [HomeController::class, 'updateProfile']);
Route::delete('/delete-profile', [HomeController::class, 'deleteProfile']);
Route::get('/promote/active/{pck}', [HomeController::class, 'activePromotion']);
// ---------------------------------------------------------------- KEYWORDS
Route::prefix('admin')
->middleware(['admin', 'admin.permission:keywords'])
->group(function(){

    Route::get(
        '/keywords',
        [KeywordController::class,'keyword']
    );

    Route::post(
        '/keywords/store',
        [KeywordController::class,'store']
    );

    Route::post(
        '/keywords/update/{id}',
        [KeywordController::class,'update']
    );

    Route::delete(
        '/keywords/delete/{id}',
        [KeywordController::class,'delete']
    );

});

// ---------------------------------------------------------------- MANAGE ADMINS
Route::prefix('admin')
->middleware(['admin', 'admin.permission:admins'])
->group(function(){

    Route::get(
        '/admins',
        [AdminAuthController::class,'account']
    );

    Route::get(
        '/admin/view/{id}',
        [AdminAuthController::class,'view']
    );

    Route::post(
        '/admin/store',
        [AdminAuthController::class,'store']
    );

    Route::post(
        '/admin/update/{id}',
        [AdminAuthController::class,'update']
    );

    Route::delete(
        '/admin/delete/{id}',
        [AdminAuthController::class,'delete']
    );

});

Route::get(
    'my-profile/{slug?}',
    [HomeController::class,'userProfile']
);

// ---------------------------------------------------------------- LOCATIONS
Route::prefix('admin')
->middleware(['admin', 'admin.permission:locations'])
->group(function(){

    Route::post('/locations/status/{id}', [LocationController::class, 'toggleStatus'])
    ->name('admin.locations.status');

    Route::get('/locations',          [LocationController::class, 'index']);
    Route::post('/locations/store',   [LocationController::class, 'store']);
    Route::post('/locations/update/{id}', [LocationController::class, 'update']);
    Route::delete('/locations/delete/{id}', [LocationController::class, 'delete']);
    Route::post('/locations/install', [LocationController::class, 'installCountry']);

});

// ---------------------------------------------------------------- CATEGORIES
Route::prefix('admin')
->middleware(['admin', 'admin.permission:categories'])
->group(function(){

    Route::get(
        '/categories',
        [CategoryController::class,'category']
    );

    Route::post(
        '/categories/store',
        [CategoryController::class,'store']
    );

    Route::post(
        '/categories/update/{id}',
        [CategoryController::class,'update']
    );

    Route::delete(
        '/categories/delete/{id}',
        [CategoryController::class,'delete']
    );

    Route::get(
        '/categories/{slug}/ads',
        [CategoryController::class,'ads']
    );

    Route::post('/reorder', [CategoryController::class, 'reorder'])->name('admin.categories.reorder');
    Route::post('/categories/star/{id}', [CategoryController::class,'star']);

});

// ---------------------------------------------------------------- CATEGORY FORMS
Route::prefix('admin')
->middleware(['admin', 'admin.permission:category_forms'])
->group(function(){
    Route::get('/category-forms', [CategoryFormController::class, 'index']);
    Route::get('/category-forms/{id}/fields', [CategoryFormController::class, 'fields']);
    Route::post('/category-forms/save', [CategoryFormController::class, 'save']);
    Route::delete('/category-forms/{id}', [CategoryFormController::class, 'destroy']);
});

// ------------------------
// ---------------------------------------------------------------- SYSTEM
Route::prefix('admin')
->middleware(['admin', 'admin.permission:system'])
->group(function(){
    Route::post('/system/clear-cache/{type}', [SystemController::class, 'clearCacheStep']);

    // ══════════════════════════════════════════
    // BACKUP MANAGER — naya
    // ══════════════════════════════════════════


    Route::get('/payment-orders', [PaymentOrderController::class,'index']);
    Route::post('/payment-orders/approve/{id}', [PaymentOrderController::class,'approve']);
    Route::post('/payment-orders/reject/{id}', [PaymentOrderController::class,'reject']);



    // purana manual-only page — chahe to rakho ya sidebar se hata do
    Route::get('/payments', [PaymentController::class,'index']);
    Route::post('/payments/store', [PaymentController::class,'store']);
    Route::post('/payments/update/{id}', [PaymentController::class,'update']);
    Route::delete('/payments/delete/{id}', [PaymentController::class,'delete']);
         Route::get('/site-settings', [SiteSettingController::class, 'edit'])
            ->name('admin.site-settings.edit');

        Route::post('/site-settings', [SiteSettingController::class, 'update'])
            ->name('admin.site-settings.update');

        Route::post('/site-settings/restore/{history}', [SiteSettingController::class, 'restore'])
            ->name('admin.site-settings.restore');

        Route::post('/site-settings/reset-defaults', [SiteSettingController::class, 'resetDefaults'])
            ->name('admin.site-settings.reset');

        Route::delete('/site-settings/history/{history}', [SiteSettingController::class, 'destroyHistory'])
            ->name('admin.site-settings.history.destroy');
    // ── NEW — unified payment gateway settings ──
    Route::get('/payment-gateways', [PaymentGatewayController::class,'index']);
    Route::post('/payment-gateways/status/{id}', [PaymentGatewayController::class,'toggleStatus']);
    Route::post('/payment-gateways/update/{id}', [PaymentGatewayController::class,'updateConfig']);

    Route::get('/backup',                 [BackupController::class, 'index'])->name('admin.backup.index');
    Route::get('/backup/browse',          [BackupController::class, 'browse'])->name('admin.backup.browse');
    Route::get('/backup/download-file',   [BackupController::class, 'downloadFile'])->name('admin.backup.downloadFile');
    Route::post('/backup/download-zip',   [BackupController::class, 'downloadZip'])->name('admin.backup.downloadZip');
    Route::post('/backup/create',         [BackupController::class, 'createBackup'])->name('admin.backup.create');
    Route::get('/backup/list',            [BackupController::class, 'listBackups'])->name('admin.backup.list');
    Route::get('/backup/download/{file}', [BackupController::class, 'downloadBackup'])->name('admin.backup.download');
    Route::delete('/backup/delete/{file}',[BackupController::class, 'deleteBackup'])->name('admin.backup.delete');
});

// ROUTE

Route::get(
    '/all-categories',
    [HomeController::class,'Allcategories']
);

Route::get(
    '/premium-ads',
    [HomeController::class,'premiumAds']
);
Route::get(
    '/get-subcategories/{id}',
    [HomeController::class,'getSubcategories']
);
Route::get(
    '/get-states/{countryId}',
    [HomeController::class, 'getStates']
);

Route::get(
    '/get-cities/{stateId}',
    [HomeController::class, 'getCities']
);
Route::post(
    '/send-phone-otp',
    [PhoneVerificationController::class,'sendOtp']
);

Route::post(
    '/verify-phone-otp',
    [PhoneVerificationController::class,'verifyOtp']
);

// ---------------------------------------------------------------- FOOTER
Route::prefix('admin')
->middleware(['admin', 'admin.permission:footer'])
->group(function(){

    Route::get(
        '/footer-sections',
        [FooterSectionController::class,'index']
    );

    Route::post(
        '/footer-sections/store',
        [FooterSectionController::class,'store']
    );

    Route::post(
        '/footer-sections/update/{id}',
        [FooterSectionController::class,'update']
    );

    Route::delete(
        '/footer-sections/delete/{id}',
        [FooterSectionController::class,'delete']
    );

    Route::post(
        '/footer-sections/assign-page',
        [FooterSectionController::class,'assignPage']
    );

});

Route::get(
    '/get-states/{country}',
    [Mysearchlocation::class, 'getStates']
);

Route::get(
    '/get-cities/{state}',
    [Mysearchlocation::class, 'getCities']
);

Route::get(
    '/get-subcategories/{category}',
    [Mysearchlocation::class, 'getSubcategories']
);

Route::get(
    '/get-slots',
    [HomeController::class,'getSlots']
);
Route::get('/dashboard/edit-ad/{pck}', [HomeController::class, 'editAds'])
    ->middleware('auth')
    ->name('edit.ad');
    Route::post(
    '/reschedule-ad',
    [HomeController::class,'reScheduleAd']
)->middleware('auth');

// ---------------------------------------------------------------- PAYMENTS
// NOTE: original group here was missing the `admin` middleware entirely — fixed.
Route::prefix('admin')
->middleware(['admin', 'admin.permission:payments'])
->group(function(){

    Route::get(
        '/payments',
        [PaymentController::class,'index']
    );

    Route::post(
        '/payments/store',
        [PaymentController::class,'store']
    );

    Route::post(
        '/payments/update/{id}',
        [PaymentController::class,'update']
    );

    Route::delete(
        '/payments/delete/{id}',
        [PaymentController::class,'delete']
    );

});

Route::post('/send-phone-otp-profile',
    [HomeController::class,'sendPhoneOtp']);
Route::post('/verify-phone-otp-profile',
    [HomeController::class,'verifyPhoneOtp']);
Route::get(
    '/category/{category}',
    [HomeController::class,'category']
);

Route::get(
    '/category/{category}/{subcategory}',
    [HomeController::class,'category']
);
Route::get('/category', function () {
    return redirect('/all-categories');
});
Route::get(
    '/locations/{slug}',
    [HomeController::class,'searchLocation']
);
Route::get(
    '/locations',
    [HomeController::class,'locationFilter']
);
// API endpoints — static, declare FIRST
Route::get('/promote/plans',   [HomeController::class, 'promotePlans'])->middleware('auth');;
Route::post('/promote/submit', [HomeController::class, 'promoteSubmit'])->middleware('auth');;

// Wallet balance
Route::get('/wallet/balance', [HomeController::class, 'walletBalance']);

// Promote page — wildcard {pck} LAST
// Example URL: /promote/abc123
Route::get('/promote/{pck}', [HomeController::class, 'PromoteAds'])->name('promote')->middleware('auth');;
 Route::post('/free-publish-ad',
    [HomeController::class,'freePublish']);
Route::post('/send-whatsapp-otp', [HomeController::class, 'sendWhatsappOtp']);
Route::post('/verify-whatsapp-otp', [HomeController::class, 'verifyWhatsappOtp']);

Route::get('/my-ads', [HomeController::class, 'myow'])->name('myow')->middleware('auth');;
Route::get('/ad-details/{pck}', [HomeController::class, 'adDetail']);
Route::post('/ad-suspen/{pck}', [HomeController::class, 'suspendAd']);

// ---------------------------------------------------------------- BLOG
Route::prefix('admin')
    ->middleware(['admin', 'admin.permission:blog'])
    ->group(function () {

        Route::get('/blog', [BlogController::class, 'index']);
        Route::get('/blog/create', [BlogController::class, 'create']);
        Route::post('/blog/store', [BlogController::class, 'store']);
        Route::get('/blog/edit/{id}', [BlogController::class, 'edit']);
        Route::post('/blog/update/{id}', [BlogController::class, 'update']);
        Route::delete('/blog/delete/{id}', [BlogController::class, 'destroy']);
        Route::delete('/blog/gallery/remove/{id}', [BlogController::class, 'removeGalleryImage']);

        Route::post('/blog/ckeditor/upload', [BlogController::class, 'ckeditorUpload'])
            ->name('blog.ckeditor.upload');

        Route::get('/blog-categories', [BlogCategoryController::class, 'index']);
        Route::post('/blog-categories/store', [BlogCategoryController::class, 'store']);
        Route::post('/blog-categories/update/{id}', [BlogCategoryController::class, 'update']);
        Route::delete('/blog-categories/delete/{id}', [BlogCategoryController::class, 'delete']);

        // ══════════════════════════════════════════
    // SITE BRANDING & THEME — naya
    // ══════════════════════════════════════════
   // SITE BRANDING & THEME
   
    });

/* -----------------------------------------------------------------
 |  PUBLIC — reading the blog
 |----------------------------------------------------------------- */
Route::get('/blog', [BlogPublicController::class, 'index']);
Route::get('/blog/category/{category:slug}', [BlogPublicController::class, 'category']);
Route::get('/blog/{blogPost:slug}', [BlogPublicController::class, 'show']);

/* -----------------------------------------------------------------
 |  SEO — sitemap
 |----------------------------------------------------------------- */
Route::get('/sitemap-blog.xml', [SitemapController::class, 'blog']);
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect']);
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback']);

Route::middleware('auth')->group(function () {
    Route::get('/verify-phone', [MobileVerificationController::class, 'show']);
    Route::post('/verify-phone/send-otp', [MobileVerificationController::class, 'sendOtp']);
    Route::post('/verify-phone/verify-otp', [MobileVerificationController::class, 'verifyOtp']);
});

Route::middleware('auth')->group(function () {

    Route::get('/make-payment/{amount}/{planId?}', [HomeController::class, 'dummy']); // ↓ neeche wala use karo
    Route::get('/make-payment/{amount}/{planId?}', [\App\Http\Controllers\PaymentController::class, 'makePayment']);
    Route::post('/manual-payment/submit', [\App\Http\Controllers\PaymentController::class, 'manualSubmit']);

    // Razorpay
    Route::post('/razorpay/create-order', [RazorpayController::class, 'createOrder']);
    Route::post('/razorpay/verify', [RazorpayController::class, 'verifyPayment']);

    // PayPal
    Route::post('/paypal/create', [PaypalController::class, 'createPayment']);
    Route::post('/paypal/capture', [PaypalController::class, 'capturePayment']);

});


