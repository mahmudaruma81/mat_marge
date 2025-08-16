<?php

use App\Http\Controllers\FAQCategoryController;
use App\Http\Controllers\FAQController;


Route::get('/faq/all',[FAQController::class,'all_faq'])->name('faq.list');
Route::get('/faq/category/{cat_id}',[FAQController::class,'faq_category'])->name('faq.category');
Route::get('/faq/{faq_id}',[FAQController::class,'faq_details'])->name('faq.details');
Route::get('/faq/search/articles',[FAQController::class,'faq_search'])->name('faq.search');


//Admin
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin']], function () {
    Route::resource('/faq-category', FAQCategoryController::class);
    Route::get('faq-category/destroy/{fAQCategory}',[FAQCategoryController::class,'delete'])->name('faq-category.destroy');
    Route::get('faq-category/edit/{fAQCategory}',[FAQCategoryController::class,'edit'])->name('faq-category.edit');
    Route::put('faq-category/update/{fAQCategory}',[FAQCategoryController::class,'update'])->name('faq-category.update');
    Route::resource('faq', FAQController::class);
    Route::get('faq/destroy/{fAQ}',[FAQController::class,'destroy'])->name('faq.destroy');
    Route::get('faq/edit/{fAQ}',[FAQController::class,'edit'])->name('faq.edit');
    Route::put('faq/update/{fAQ}',[FAQController::class,'update'])->name('faq.update');
    Route::post('faq/update-status', [FAQController::class,'update_status'])->name('faq.update-status');

});

