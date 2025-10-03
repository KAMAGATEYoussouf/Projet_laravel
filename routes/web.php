<?php

use App\Models\Employer;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\ConfigurationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [Authcontroller::class, 'login'])->name('login');
Route::post('/', [Authcontroller::class, 'handlelogin'])->name('handlelogin');

Route::get('/validate-account/{email}', [AdminController::class, 'defineAccess']);
Route::post('/validate-account/{email}', [AdminController::class, 'submitDefineAccess'])->name('submitDefineAccess');


//Route securisé

Route::middleware('auth')->group(function(){
    Route::get('dashboard', [AppController::class, 'index'])->name('dashboard');


    Route::prefix('departement')->group(function (){
        Route::get('/', [DepartementController::class, 'index'])->name('departement.index');
        Route::get('/departement', [DepartementController::class, 'create'])->name('departement.create');
        Route::post('/departement', [DepartementController::class, 'store'])->name('departement.store');
        Route::get('/edit/{departement}', [DepartementController::class, 'edit'])->name('departement.edit');
        Route::put('/update/{departement}', [DepartementController::class, 'update'])->name('departement.update');
        Route::get('/{departement}', [DepartementController::class, 'delete'])->name('departement.delete');
    });

    Route::prefix('employer')->group(function (){
        Route::get('/', [EmployerController::class, 'index'])->name('employer.index');
        Route::get('/create', [EmployerController::class, 'create'])->name('employer.create');
        Route::get('/edit/{employer}', [EmployerController::class, 'edit'])->name('employer.edit');

        //Route d'action
        Route::post('/store', [EmployerController::class, 'store'])->name('employer.store');
        Route::put('/update/{employer}', [EmployerController::class, 'update'])->name('employer.update');
        Route::get('/{employer}', [EmployerController::class, 'delete'])->name('employer.delete');
    });
    Route::prefix('configurations')->group(function(){
        Route::get('/', [ConfigurationController::class, 'index'])->name('configurations');
        Route::get('/create', [ConfigurationController::class, 'create'])->name('configuration.create');


//Route d'action
Route::post('/store', [ConfigurationController::class, 'store'])->name('configurations.store');
Route::get('/{configuration}', [ConfigurationController::class, 'delete'])->name('configuration.delete');
    });

    Route::prefix('administrateurs')->group(function(){
        Route::get('/', [AdminController::class, 'index'])->name('administrateurs.index');
        Route::get('/create', [AdminController::class, 'create'])->name('administrateurs.create');

        //Route d'action

        Route::post('/store', [AdminController::class, 'store'])->name('administrateurs.store');
        Route::put('/update/{administrateur}',[AdminController::class, 'update'])->name('Administrateurs.update');
        Route::get('/delete/{user}', [AdminController::class, 'delete'])->name('administrateurs.delete');


    });

    Route::prefix('payment')->group(function(){
        Route::get('/', [PaymentController::class, 'index'])->name('payments');
Route::get('/init', [PaymentController::class, 'initPayment'])->name('payment.init');
Route::get('/download-invoice/{payment}', [PaymentController::class, 'downloadInvoice'])->name('payment.download');
    });
});


