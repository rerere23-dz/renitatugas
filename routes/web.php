<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserController;

Route::resource('users', UserController::class);


Route::resource('inventories', InventoryController::class);


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


Route::middleware('auth')->group(function () {

    Route::get('/inventories', [InventoryController::class, 'index'])
        ->name('inventories.index');

    Route::get('/borrowings', [BorrowingController::class, 'index'])
        ->name('borrowings.index');

});


Route::middleware(['auth'])->group(function () {

    // 🔄 BORROWINGS
    Route::get('/borrowings', [BorrowingController::class, 'index'])
        ->name('borrowings.index');

    Route::get('/borrowings/create', [BorrowingController::class, 'create'])
        ->name('borrowings.create');

    Route::post('/borrowings', [BorrowingController::class, 'store'])
        ->name('borrowings.store');

    Route::patch('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])
        ->name('borrowings.approve');

    Route::patch('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])
        ->name('borrowings.reject');

    Route::patch('/borrowings/{borrowing}/return', [BorrowingController::class, 'return'])
        ->name('borrowings.return');

    // 🏢 DIVISIONS (CRUD)
    Route::resource('divisions', DivisionController::class);

    // 👤 PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/borrowings/{borrowing}/pdf', 
    [BorrowingController::class, 'pdf']
)->name('borrowings.pdf');

});

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});


require __DIR__.'/auth.php';
