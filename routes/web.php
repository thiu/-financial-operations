<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GetController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ClientsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\CreditAnalysisController;
use App\Http\Controllers\ClientAccessesControllers;
use App\Http\Controllers\ContractsClientsController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__.'/auth.php';

Route::middleware('auth', 'permission:system access')->group(function () {

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::controller(ProfileController::class)->group(function () {
            Route::get('', 'index')->name('index');
            Route::put('darkmode', 'darkMode')->name('darkmode');
            Route::put('update', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
            Route::post('destroyphoto', 'destroyPhoto')->name('destroy.photo');
        });
        Route::controller(PasswordController::class)->group(function () {
            Route::put('update-password', 'update')->name('password')->middleware(HandlePrecognitiveRequests::class);
        });
    });

    Route::prefix('clients')->name('clients.')->group(function () {
        Route::controller(ClientsController::class)->group(function() {
            Route::match(['get', 'post'], '', ['uses' => 'index'])->name('index')->middleware('permission:show client');
            
            Route::middleware('permission:write client')->group(function () {
                Route::post('store', 'store')->name('store')->middleware(HandlePrecognitiveRequests::class);
                Route::put('{id}', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
                Route::delete('{id}', 'destroy')->name('destroy');
                // Route::post('user-store', 'userStore')->name('user.store')->middleware(HandlePrecognitiveRequests::class);
            });
        });

        Route::controller(ClientAccessesControllers::class)->prefix('accesses')->name('accesses.')->group(function () {
            Route::middleware('permission:write client')->prefix('{id}')->group(function () {
                Route::match(['get', 'post'], '', ['uses' => 'index'])->name('index');
                Route::post('store', 'store')->name('store')->middleware(HandlePrecognitiveRequests::class);
                Route::put('{client_id}/update', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
                Route::put('password', 'password')->name('password')->middleware(HandlePrecognitiveRequests::class);
                Route::delete('destroy', 'destroy')->name('destroy');
                Route::put('attach/client/user', 'attach')->name('attach')->middleware(HandlePrecognitiveRequests::class);
            });
        });
    });

    Route::prefix('users')->name('users.')->group(function () {
        Route::controller(UsersController::class)->group(function() {
            Route::match(['get', 'post'], '', ['uses' => 'index'])->name('index')->middleware('permission:show user');
            Route::middleware('role:super-admin')->group(function () {
                Route::post('store', 'store')->name('store')->middleware(HandlePrecognitiveRequests::class);
                Route::put('{id}', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
                Route::delete('{id}', 'destroy')->name('destroy');
            });
            Route::middleware('permission:manage user')->group(function () {
                Route::put('password/{id}', 'password')->name('password')->middleware(HandlePrecognitiveRequests::class);
            });
        });
    });

    Route::prefix('documents')->name('documents.')->group(function () {

        Route::prefix('credit-analysis')->name('credit-analysis.')->controller(CreditAnalysisController::class)->group(function() {
            Route::match(['get', 'post'], '', ['uses' => 'index'])->name('index')->middleware('permission:show credit analysis');
            
        });
    });
    
    // Route::prefix('contracts')->name('contracts.')->group(function () {

    //     Route::controller(ContractsClientsController::class)->prefix('clients')->name('clients.')->group(function() {
            
    //         Route::match(['get', 'post'], '', ['uses' => 'index'])->name('index')->middleware('permission:show client contract');

    //         Route::middleware('permission:write client contract')->group(function () {
    //             Route::post('upload', 'upload')->name('upload')->middleware(HandlePrecognitiveRequests::class);
    //             Route::post('store', 'store')->name('store')->middleware(HandlePrecognitiveRequests::class);
    //             Route::put('{id}', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
    //             Route::delete('{id}', 'destroy')->name('destroy');
    //         });

    //     });
    // });

    Route::prefix('get')->name('get.')->group(function () {
        Route::controller(GetController::class)->group(function () {
            Route::get('states', 'states')->name('states');
            Route::get('cities', 'cities')->name('cities');
            Route::middleware('permission:write client')->group(function () {
                Route::get('users-by-name', 'usersByName')->name('usersbyname');
            });
        });
    });

});
