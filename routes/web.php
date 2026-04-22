<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ReportController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('dashboard');

    Route::middleware(['employee_or_admin'])->group(function () {
Route::resource('vehicles', VehicleController::class);
        Route::resource('customers', CustomerController::class);
        Route::resource('rentals', RentalController::class);
        Route::get('/rentals/{rental}/receipt', [ReceiptController::class, 'show'])->name('rentals.receipt');
        Route::post('/availability/check', [RentalController::class, 'checkAvailability'])->name('availability.check');
        Route::middleware(['auth'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
        });

  Route::middleware(['admin'])->group(function () {

    Route::get('/employees', [EmployeeController::class,'index'])->name('employees.index');

    Route::get('/employees/create',[EmployeeController::class,'create'])->name('employees.create');

    Route::post('/employees',[EmployeeController::class,'store'])->name('employees.store');

    Route::get('/employees/{employee}/edit',[EmployeeController::class,'edit'])->name('employees.edit');

    Route::put('/employees/{employee}',[EmployeeController::class,'update'])->name('employees.update');

    Route::delete('/employees/{employee}',[EmployeeController::class,'destroy'])->name('employees.destroy');

        Route::get('/activity-logs', [EmployeeController::class, 'logs'])->name('activity.logs');
});
});

require __DIR__.'/auth.php';