<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Beranda
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Detail Event (Public)
Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');


/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Export Excel
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/events/export', [EventController::class, 'export'])
        ->name('admin.events.export');


    Route::delete(
    '/admin/events/bulk-delete',
    [EventController::class, 'bulkDelete']
)->name('admin.events.bulkDelete');

    /*
    |--------------------------------------------------------------------------
    | Event CRUD
    |--------------------------------------------------------------------------
    */

    Route::resource('admin/events', EventController::class)
        ->except('show')
        ->names([
            'index'   => 'admin.events.index',
            'create'  => 'admin.events.create',
            'store'   => 'admin.events.store',
            'edit'    => 'admin.events.edit',
            'update'  => 'admin.events.update',
            'destroy' => 'admin.events.destroy',
        ]);

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';