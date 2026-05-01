<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\CustomerPackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Default Dashboard (fallback)
|--------------------------------------------------------------------------
*/
/*
|--------------------------------------------------------------------------
| Profile (All authenticated users)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'agent') {
        return redirect()->route('agent.dashboard');
    } else {
        return redirect()->route('customer.dashboard');
    }
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
| - Manage Agents (CRUD)
| - Manage Packages (CRUD)
| - Manage Users
| - View Reports (Sales, Bookings, Agent Performance)
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.') // 👈 ADD THIS
    ->group(function () {

    Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->name('dashboard');

    // Agents Management
    Route::resource('agents', AgentController::class);

    // Packages Management
    Route::resource('packages', PackageController::class);

    // Users Management
    Route::resource('users', UserController::class)->except(['show']);

    // Reports
    Route::prefix('reports')->group(function () {
        Route::get('/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/bookings', [ReportController::class, 'bookings'])->name('reports.bookings');
        Route::get('/agents', [ReportController::class, 'agentPerformance'])->name('reports.agents');
    });
});

/*
|--------------------------------------------------------------------------
| TRAVEL AGENT ROUTES
|--------------------------------------------------------------------------
| - Manage Bookings (Create/Update/Cancel)
| - Create & Link Itineraries
| - Process Payments (Record + Track Status)
| - Issue Vouchers
*/
Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function () {

    Route::get('/dashboard', function () {
        return view('agent.dashboard');
    })->name('dashboard');

    // Bookings Management
    Route::resource('bookings', BookingController::class);
    
    // Booking status transitions
    Route::patch('/bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::patch('/bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');

    // Itineraries (linked to bookings)
    Route::resource('itineraries', ItineraryController::class)->only(['index', 'create', 'store', 'show']);

    // Payments (Record + Update Status)
    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store', 'show', 'update']);

    // Vouchers
    Route::resource('vouchers', VoucherController::class)->only(['index', 'create', 'store', 'show']);
});

/*
|--------------------------------------------------------------------------
| CUSTOMER ROUTES
|--------------------------------------------------------------------------
| - Register/Login (auth.php)
| - Dashboard
| - Browse Packages
| - Reserve Package
| - Cancel Booking
| - View Booking History
|
| Booking Flow:
| 1. Customer reserves package
| 2. Agent confirms booking
| 3. Payment is processed
| 4. Voucher is issued
*/
Route::middleware(['auth', 'role:customer'])->prefix('customer')->group(function () {

    Route::get('/dashboard', function () {
        return view('customer.dashboard');
    })->name('customer.dashboard');

    // Browse Packages (read-only)
    Route::get('/packages', [CustomerPackageController::class, 'index'])->name('customer.packages.index');
    Route::get('/packages/{package}', [CustomerPackageController::class, 'show'])->name('customer.packages.show');

    // Bookings Management
    Route::post('/bookings', [BookingController::class, 'store'])->name('customer.bookings.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('customer.bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('customer.bookings.show');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('customer.bookings.cancel');

    // View Booking History
    Route::get('/bookings/history', [BookingController::class, 'history'])->name('customer.bookings.history');
});

require __DIR__.'/auth.php';
