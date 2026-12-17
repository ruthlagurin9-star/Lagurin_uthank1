<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('debtors', DebtorController::class)->only(['index', 'create', 'store', 'show']);

Route::get('reports/daily-collection', [ReportController::class, 'dailyCollection'])
    ->name('reports.daily-collection');

Route::get('report/overdue', [ReportController::class, 'overdue']);
