<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\UserMiddelware;
use App\Http\Middleware\AdminMiddelware;
use App\Http\Middleware\BrandMiddelware;
use App\Http\Controllers\API\AppController;
use App\Http\Middleware\ReviewerMiddelware;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TaskController;
use App\Http\Controllers\API\CountryController;
use App\Http\Controllers\API\ReviewerController;
use App\Http\Controllers\API\SocialMediaController;
use App\Http\Controllers\API\ReviewerDashboardController;
use App\Http\Middleware\CommonBrandOrPerformerMiddleware;
use App\Http\Controllers\API\SocialMediaServiceController;


Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('signup', 'signUp');
    Route::post('signin', 'signIn');
    Route::post('forgot-password', 'forgotPassword');
    Route::put('set-new-password', 'setNewPassword'); // point to controller method
    Route::post('verify-otp', 'otpVerify');
    Route::post('changepassword', 'changePassword');  
    Route::post('refreshtoken', 'refreshToken');  
    Route::post('signout', 'signOut');  
});

Route::prefix('app')->group(function () {
    Route::middleware(UserMiddelware::class)->controller(AppController::class)->group(function () {
    });
    Route::middleware(BrandMiddelware::class)->group(function () {
        Route::controller(AppController::class)->group(function () {});
        Route::controller(TaskController::class)->group(function () {
            Route::post('create','createTask');
            Route::get('all','myTask');
        });
        
    });

    Route::middleware(CommonBrandOrPerformerMiddleware::class)->controller(AppController::class)->group(function () {
        Route::put('edit-profile', 'updateProfile');
        Route::post('switchRole', 'switchProfile');
        Route::get('allsocial', 'allSocialMedia');
        Route::put('socialverification/{id}', 'verifiedRequest');
    });
});


Route::prefix('reviewer')->middleware(ReviewerMiddelware::class)->group(function () {
    Route::controller(ReviewerDashboardController::class)->prefix('account-verification')->group(function () {
            Route::get('all', 'allVerificationRequest');
            Route::get('view/{id}', 'viewSocialAccountVerify');
            Route::post('approved', 'VerifySocialAccount');
            Route::post('rejected', 'rejectSocialAccount');
    });
});

Route::prefix('admin')->middleware(AdminMiddelware::class)->group(function(){
    Route::controller(CountryController::class)->group(function(){
        Route::post('add-countrie', 'addNewCountry');
        Route::get('all-countrie', 'viewAllCountries');
        Route::put('edit-countrie/{id}', 'editCountry');
        Route::delete('delete-countrie/{id}', 'deleteCountry');
    });

    Route::prefix('social-media')->group(function () {
        Route::controller(SocialMediaController::class)->group(function(){
            Route::post('/add', 'addPlatform');
            Route::get('/all', 'viewAllPlatforms');
            Route::PUT('/edit/{id}', 'editPlatform');
            Route::delete('/delete/{id}','deletePlatform');
        });
    });

    Route::prefix('engagements')->group(function () {
        Route::controller(SocialMediaServiceController::class)->group(function(){
            Route::post('/add',  'addEngagement');
            Route::get('/all', 'viewAllEngagements');
            Route::put('/edit/{id}', 'editEngagement');
            Route::delete('/delete/{id}', 'deleteEngagement');
        });
    });

    Route::prefix('reviewer')->group(function () {
        Route::controller(ReviewerController::class)->group(function(){
            Route::post('/add',  'addReviewer');
            Route::get('/all',  'allReviewer');
            Route::post('/action/{id}',  'actionReviewer');
            Route::get('/view/{id}',  'viewReviewer');
        });
    });
});
