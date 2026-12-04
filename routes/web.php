<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

// Redirect homepage to Loans
Route::get('/', function () {
    return redirect()->route('loans.index');
});

// Loans routes
Route::resource('loans', LoanController::class)
    ->only(['index', 'show']);

// Debtors routes
Route::resource('debtors', DebtorController::class)
    ->only(['index', 'show']);
