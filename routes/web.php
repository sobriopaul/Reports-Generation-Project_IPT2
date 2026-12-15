<?php

use App\Http\Controllers\DailyCollectionReportController;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/debtor', [DebtorController::class, 'index'])->name('debtors.index');
Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtors.show');
Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
Route::get('/reports/daily-collection', DailyCollectionReportController::class)->name('reports.daily-collection');
