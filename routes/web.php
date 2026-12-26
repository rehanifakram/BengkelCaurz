<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:pelanggan')->group(function () {
        Route::get('/my-motorcycles', [CustomerPortalController::class, 'motorcycles'])->name('customer.motorcycles.index');
        Route::post('/my-motorcycles', [CustomerPortalController::class, 'storeMotorcycle'])->name('customer.motorcycles.store');
        Route::delete('/my-motorcycles/{motorcycle}', [CustomerPortalController::class, 'destroyMotorcycle'])->name('customer.motorcycles.destroy');

        Route::get('/my-bookings', [CustomerPortalController::class, 'bookings'])->name('customer.bookings.index');
        Route::get('/my-bookings/create', [CustomerPortalController::class, 'createBooking'])->name('customer.bookings.create');
        Route::post('/my-bookings', [CustomerPortalController::class, 'storeBooking'])->name('customer.bookings.store');
        Route::get('/my-bookings/{workOrder}', [CustomerPortalController::class, 'showBooking'])->name('customer.bookings.show');
        Route::delete('/my-bookings/{workOrder}', [CustomerPortalController::class, 'cancelBooking'])->name('customer.bookings.cancel');
    });

    Route::middleware('role:pemilik,staf')->group(function () {
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
        Route::post('/customers/{customer}/motorcycles', [CustomerController::class, 'storeMotorcycle'])->name('motorcycles.store');
        Route::delete('/motorcycles/{motorcycle}', [CustomerController::class, 'destroyMotorcycle'])->name('motorcycles.destroy');

        Route::get('/work-orders', [WorkOrderController::class, 'index'])->name('work-orders.index');
        Route::get('/work-orders/create', [WorkOrderController::class, 'create'])->name('work-orders.create');
        Route::post('/work-orders', [WorkOrderController::class, 'store'])->name('work-orders.store');
        Route::get('/work-orders/{workOrder}', [WorkOrderController::class, 'show'])->name('work-orders.show');
        Route::patch('/work-orders/{workOrder}/status', [WorkOrderController::class, 'updateStatus'])->name('work-orders.status');
        Route::patch('/work-orders/{workOrder}/machining', [WorkOrderController::class, 'updateMachiningFee'])->name('work-orders.machining');
        Route::post('/work-orders/{workOrder}/services', [WorkOrderController::class, 'addService'])->name('work-orders.services.add');
        Route::delete('/work-orders/{workOrder}/services/{workOrderService}', [WorkOrderController::class, 'removeService'])->name('work-orders.services.remove');
        Route::post('/work-orders/{workOrder}/spareparts', [WorkOrderController::class, 'addSparepart'])->name('work-orders.spareparts.add');
        Route::delete('/work-orders/{workOrder}/spareparts/{workOrderSparepart}', [WorkOrderController::class, 'removeSparepart'])->name('work-orders.spareparts.remove');

        Route::get('/spareparts', [SparepartController::class, 'index'])->name('spareparts.index');
        Route::post('/purchases', [SparepartController::class, 'storePurchase'])->name('purchases.store');
    });

    Route::middleware('role:pemilik')->group(function () {
        Route::post('/spareparts', [SparepartController::class, 'store'])->name('spareparts.store');
        Route::put('/spareparts/{sparepart}', [SparepartController::class, 'update'])->name('spareparts.update');
        Route::delete('/spareparts/{sparepart}', [SparepartController::class, 'destroy'])->name('spareparts.destroy');

        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.csv');
        Route::get('/reports/print', [ReportController::class, 'printPdf'])->name('reports.print');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
