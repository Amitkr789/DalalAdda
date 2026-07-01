<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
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
Route::get('/', [HomeController::class, 'home']);
Route::get('/login', [AuthController::class, 'login'])
    ->name('login')
    ->middleware('guest');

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
Route::post('/paypal/create', [PaypalController::class, 'createPayment']);
Route::post('/paypal/capture', [PaypalController::class, 'capturePayment']);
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
Route::prefix('admin')
->middleware('admin')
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

});
Route::post(
    '/upload-editor-image',
    [App\Http\Controllers\EditorController::class,'upload']
);
Route::prefix('admin')
->middleware('admin')
->group(function(){

    Route::get(
        '/ads',
        [AdsController::class,'index']
    );

    Route::post(
        '/ads/status',
        [AdsController::class,'changeStatus']
    );

    Route::delete(
        '/ads/delete/{id}',
        [AdsController::class,'destroy']
    );

});

Route::prefix('admin')
->middleware('admin')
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
Route::get(
    '/make-payment/{amount}',
    [PaymentController::class,'makePayment']
)->middleware('auth');

Route::prefix('admin')
->middleware('admin')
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

});

Route::get(
    'page/{slug}',
    [CmsController::class,'show']
);
Route::post(

    '/admin/user/wallet/{id}',

    [UserController::class,'walletUpdate']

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
Route::prefix('admin')
->middleware('admin')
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

Route::prefix('admin')
->middleware('admin')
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

Route::prefix('admin')
->middleware('admin')
->group(function(){

    // CATEGORY PAGE
    Route::get(
        '/categories',
        [CategoryController::class,'category']
    );

    // STORE
    Route::post(
        '/categories/store',
        [CategoryController::class,'store']
    );

    // UPDATE
    Route::post(
        '/categories/update/{id}',
        [CategoryController::class,'update']
    );

    // DELETE
    Route::delete(
        '/categories/delete/{id}',
        [CategoryController::class,'delete']
    );

    // CATEGORY ADS
    Route::get(
        '/categories/{slug}/ads',
        [CategoryController::class,'ads']
    );

});
// -----------------------------------------------------------------------New Updated------------------------------
Route::prefix('admin')
->middleware('admin')
->group(function(){
Route::get('/category-forms', [CategoryFormController::class, 'index']);
Route::get('/category-forms/{id}/fields', [CategoryFormController::class, 'fields']);
Route::post('/category-forms/save', [CategoryFormController::class, 'save']);
Route::delete('/category-forms/{id}', [CategoryFormController::class, 'destroy']);
// routes/admin.php (or wherever your admin routes are)
Route::post('/ads/update/{id}', [AdsController::class, 'update'])->name('admin.ads.update');
Route::post('/reorder', [CategoryController::class, 'reorder'])->name('admin.categories.reorder');
Route::post('/system/clear-cache/{type}', [SystemController::class, 'clearCacheStep']);

    // LOCATION PAGE

    Route::get('/locations',          [LocationController::class, 'index']);
Route::post('/locations/store',   [LocationController::class, 'store']);
Route::post('/locations/update/{id}', [LocationController::class, 'update']);
Route::delete('/locations/delete/{id}', [LocationController::class, 'delete']);
 
Route::post('/locations/install', [LocationController::class, 'installCountry']);

    Route::post(
    '/categories/star/{id}',
    [CategoryController::class,'star']
);
Route::post(
    '/ads/star/{id}',
    [AdsController::class,'star']
);
 Route::get(
        '/images',
        [AdsController::class,'imagesview']
    );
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

Route::prefix('admin')
->middleware('admin')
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

    /*
    =====================================
    ASSIGN CMS PAGE TO FOOTER SECTION
    =====================================
    */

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

Route::prefix('admin')->group(function(){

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

Route::prefix('admin')
->middleware('admin')
->group(function () {

Route::post(
    '/users/bulk-delete',
    [UserController::class,'bulkDelete']
);

Route::post(
    '/users/bulk-block',
    [UserController::class,'bulkBlock']
);

});

Route::prefix('admin')
->middleware('admin')
->group(function () {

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
Route::post(
    '/ckeditor/upload',
    [CmsController::class,'ckeditorUpload']
)->name('ckeditor.upload');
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