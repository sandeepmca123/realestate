<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\AuthController;

Route::get('/properties', [PropertyController::class, 'index']);

Route::get('/featuredProperty', [PropertyController::class, 'featuredProperty']);

Route::get('/properties/{id}', [PropertyController::class, 'show']);

Route::get('/faqs', [PropertyController::class, 'faqs']);

Route::get('/property-types', [PropertyController::class, 'propertyTypes']);

Route::get('/space-uses', [PropertyController::class, 'spaceUses']);

Route::get('/locations', [PropertyController::class, 'locations']);

Route::get('/filters', [PropertyController::class, 'additionalFilters']);

// Route::post('/searchDataSave', [PropertyController::class, 'searchDataFilter']);

Route::get('/property-columns', [PropertyController::class, 'getPropertyColumns']);

Route::get('/removeFeatured', [PropertyController::class, 'removeFeatured']);

Route::get('/blogs', [PropertyController::class, 'blogs']);

Route::get('/blogs/{slug}', [PropertyController::class, 'blogDetail']);

Route::get('/advanced-properties', [PropertyController::class, 'advancedFilters']);

Route::get('/team', [PropertyController::class, 'team']);

Route::get('/services', [PropertyController::class, 'services']);

Route::get('/moreservices', [PropertyController::class, 'moreservices']);

Route::get('/information', [PropertyController::class, 'information']);

Route::post('/contact-inquiry', [PropertyController::class, 'saveInquiry']);

Route::post('/visit-request', [PropertyController::class, 'visitRequest']);

Route::post('/customer/send-otp', [AuthController::class, 'sendOtp']);

Route::post('/customer/verify-otp', [AuthController::class, 'verifyOtp']);

Route::post('/customer/login', [AuthController::class, 'login']);

Route::post('/customer/check-user', [AuthController::class, 'checkUser']);

Route::get("/agent/profile/{id}", [PropertyController::class, 'agentProfile']);

Route::post('/property-view', [PropertyController::class, 'trackPropertyView']);

Route::get('/sold-properties', [PropertyController::class, 'soldProperties']);

Route::get('/customer/profile/{id}', [AuthController::class, 'profile']);

Route::post('/customer/profile/update', [AuthController::class, 'updateProfile']);

Route::post('/customer/change-password', [AuthController::class, 'changePassword']);