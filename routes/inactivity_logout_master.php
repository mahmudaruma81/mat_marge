<?php

/*
|--------------------------------------------------------------------------
| Refund System Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Admin Panel

use App\Http\Controllers\InactivityLogoutMasterController;

Route::group(['prefix' =>'admin', 'middleware' => ['auth', 'admin']], function(){
    Route::controller(InactivityLogoutMasterController::class)->group(function () {
        Route::get('/inactivity-logout-master-config', 'config')->name('inactivity_logout_master');
        Route::post('/inactivity-logout-master-config/save','save')->name('inactivity_logout_master_save');

        
    });
});

