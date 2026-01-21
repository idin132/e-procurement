<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Panitia\TenderController;
use App\Http\Controllers\Vendor\BidController;
use App\Models\Tender;

Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'registerStore']);

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);

// Group khusus Panitia
Route::middleware(['auth', 'role:panitia'])->group(function () {
    Route::get('/dashboard-panitia', function () {
        return view('panitia.dashboard');
    });
    // Route tambah tender, dsb
    Route::get('/dashboard-panitia', [TenderController::class, 'index']);
    Route::get('/panitia/tender/create', [TenderController::class, 'create']);
    Route::post('/panitia/tender', [TenderController::class, 'store']);
    Route::get('/panitia/tender/{id}/evaluate', [TenderController::class, 'evaluate']);
    Route::post('/panitia/tender/{tender_id}/winner/{bid_id}', [TenderController::class, 'setWinner']);
});


// Group khusus Vendor
Route::middleware(['auth', 'role:vendor'])->group(function () {
    Route::get('/dashboard-vendor', function () {
        $tenders = Tender::where('status', 'open')->get();
        return view('vendor.dashboard', compact('tenders'));
    });

    Route::get('/vendor/tender/{id}/bid', [BidController::class, 'create']);
    Route::post('/vendor/tender/{id}/bid', [BidController::class, 'store']);
});