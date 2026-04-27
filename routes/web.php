<?php

use App\Http\Controllers\Panel\PanelDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Panel\PanelHomeController;
use App\Http\Controllers\Panel\PanelCustomersController;
use App\Http\Controllers\Panel\PanelCustomerController;
use App\Http\Controllers\Panel\PanelSettingsController;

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

Route::get('/', [PanelHomeController::class, 'panelHome'])
    ->name('panel.home')
    ->middleware('auth');

Route::get('/dashboard', [PanelDashboardController::class, 'panelDashboard'])
    ->name('panel.dashboard')
    ->middleware('auth');

Route::post('/dashboard/add/order', [PanelDashboardController::class, 'panelDashboardAddOrder'])
    ->name('panel.dashboard.add.order')
    ->middleware('auth');

Route::get('/dashboard/edit-status/order/{id}/{status}', [PanelDashboardController::class, 'panelDashboardEditStatusOrder'])
    ->name('panel.dashboard.edit.status.order')
    ->middleware('auth');

Route::get('/dashboard/get/order/{id}', [PanelDashboardController::class, 'panelDashboardGetOrder'])
    ->name('panel.dashboard.get.order')
    ->middleware('auth');    

Route::get('/customers', [PanelCustomersController::class, 'panelCustomers'])
    ->name('panel.customers')
    ->middleware('auth');

Route::get('/customer/{id}', [PanelCustomerController::class, 'panelCustomer'])
    ->name('panel.customer')
    ->middleware('auth');

Route::post('/customer/edit/{id}', [PanelCustomerController::class, 'panelCustomerEdit'])
    ->name('panel.edit.customer')
    ->middleware('auth');

Route::get('/settings', [PanelSettingsController::class, 'panelSettings'])
    ->name('panel.settings')
    ->middleware('auth');    

Route::post('/settings/edit', [PanelSettingsController::class, 'panelSettingsEdit'])
    ->name('panel.settings.edit')
    ->middleware('auth'); 

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->name('dashboard');


//->middleware(['auth', 'verified'])

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
