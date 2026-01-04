<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

use App\Http\Controllers\FurnitureController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\RentPaymentController;
use App\Http\Controllers\ElectricityBillController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Resource route for Furniture (all CRUD routes)
// Route::resource('furniture', FurnitureController::class);


Route::get('/furnitures', [FurnitureController::class,'index'])->name('furnitures');
Route::get('/furnitures/create',[FurnitureController::class,'create'])->name('furnitures.create');

Route::get('/rooms', [RoomController::class, 'index'])->name('rooms');
Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');
Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');


Route::get('/tenants', [TenantController::class, 'index'])->name('tenants');
Route::get('/tanants/create', [TenantController::class, 'create'])->name('tenants.create');

Route::get('/rentpayments', [RentPaymentController::class, 'index'])->name('rentpayments');
Route::get('/electricitybills', [ElectricityBillController::class, 'index'])->name('electricitybills');

require __DIR__.'/settings.php';
