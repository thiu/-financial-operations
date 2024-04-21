<?php

use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\ClientsController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\ContractsClientsController;
use App\Http\Controllers\ContractsController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\EmployeesController;
use App\Http\Controllers\GetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsersController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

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
            Route::post('darkmode', 'darkMode')->name('darkmode');
            Route::post('update', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
            Route::post('destroyphoto', 'destroyPhoto')->name('destroy.photo');
        });
        Route::controller(PasswordController::class)->group(function () {
            Route::put('update', 'update')->name('password')->middleware(HandlePrecognitiveRequests::class);
        });
    });

    Route::prefix('clients')->name('clients.')->group(function () {
        Route::controller(ClientsController::class)->group(function() {
            Route::match(['get', 'post'], '', ['uses' => 'index'])->name('index')->middleware('permission:show client');
            Route::middleware('permission:write client')->group(function () {
                Route::post('store', 'store')->name('store')->middleware(HandlePrecognitiveRequests::class);
                Route::put('{id}', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
                Route::delete('{id}', 'destroy')->name('destroy');
            });
        });
    });

    Route::prefix('companies')->name('companies.')->group(function () {
        Route::controller(CompaniesController::class)->group(function() {
            Route::match(['get', 'post'], '', ['uses' => 'index'])->name('index')->middleware('permission:show company');
            Route::middleware('permission:write company')->group(function () {
                Route::post('store', 'store')->name('store')->middleware(HandlePrecognitiveRequests::class);
                Route::put('{id}', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
                Route::delete('{id}', 'destroy')->name('destroy');
            });
        });
    });

    Route::prefix('departments')->name('departments.')->group(function () {
        Route::controller(DepartmentsController::class)->group(function() {
            Route::match(['get', 'post'], '', ['uses' => 'index'])->name('index')->middleware('permission:show department');
            Route::middleware('permission:write department')->group(function () {
                Route::post('store', 'store')->name('store')->middleware(HandlePrecognitiveRequests::class);
                Route::put('{id}', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
                Route::delete('{id}', 'destroy')->name('destroy');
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
    
    Route::prefix('employees')->name('employees.')->group(function () {
        Route::controller(EmployeesController::class)->group(function() {
            Route::match(['get', 'post'], '', ['uses' => 'index'])->name('index')->middleware('permission:show employee');
            Route::middleware('permission:write client')->group(function () {
                Route::post('store', 'store')->name('store')->middleware(HandlePrecognitiveRequests::class);
                Route::put('{id}', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
                Route::delete('{id}', 'destroy')->name('destroy');
                Route::put('banks/{id}', 'banks')->name('banks')->middleware(HandlePrecognitiveRequests::class);
            });
        });
    });
    
    Route::prefix('contracts')->name('contracts.')->group(function () {

        Route::controller(ContractsClientsController::class)->prefix('clients')->name('clients.')->group(function() {
            
            Route::match(['get', 'post'], '', ['uses' => 'index'])->name('index')->middleware('permission:show client contract');

            Route::middleware('permission:write client contract')->group(function () {
                Route::post('upload', 'upload')->name('upload')->middleware(HandlePrecognitiveRequests::class);
                Route::post('store', 'store')->name('store')->middleware(HandlePrecognitiveRequests::class);
                Route::put('{id}', 'update')->name('update')->middleware(HandlePrecognitiveRequests::class);
                Route::delete('{id}', 'destroy')->name('destroy');
            });

        });
    });

    Route::prefix('get')->name('get.')->group(function () {
        Route::controller(GetController::class)->group(function () {
            Route::get('states', 'states')->name('states');
            Route::get('cities', 'cities')->name('cities');
        });
    });

});
