<?php

use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\CallingRateController;
use App\Http\Controllers\Api\CampaignImageController;
use App\Http\Controllers\Api\InquiryController;
use App\Http\Controllers\Api\PackageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/packages', [PackageController::class, 'index']);
Route::get('/calling-rates', [CallingRateController::class,'index',]);

Route::get('/blogs', [BlogController::class,'index',]);

Route::get('/blogs/{slug}', [BlogController::class,'show',]);

Route::post('/inquiries', [InquiryController::class,'store',])->middleware('throttle:5,1');

Route::get('/campaign-image', [CampaignImageController::class,'show',]);