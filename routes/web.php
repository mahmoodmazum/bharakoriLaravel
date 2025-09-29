<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\OccasionController;
use App\Http\Controllers\AttributeController;

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('categories', CategoryController::class);
Route::resource('subcategories', SubCategoryController::class);
Route::resource('occasions', OccasionController::class);



Route::resource('attributes', AttributeController::class);
