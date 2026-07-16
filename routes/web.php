<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterJasaController;
use App\Http\Controllers\MasterPartController;
use App\Http\Controllers\MasterMekanikController;
use App\Http\Controllers\MasterCustomerController;
use App\Http\Controllers\FormSAController;
use App\Http\Controllers\WorkOrderController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// ── Master Jasa ──────────────────────────
Route::get('/master-jasa', [MasterJasaController::class, 'index'])->name('master-jasa.index');
Route::get('/master-jasa/data', [MasterJasaController::class, 'data'])->name('master-jasa.data');
Route::post('/master-jasa', [MasterJasaController::class, 'store'])->name('master-jasa.store');
Route::put('/master-jasa/{masterJasa}', [MasterJasaController::class, 'update'])->name('master-jasa.update');
Route::delete('/master-jasa/{masterJasa}', [MasterJasaController::class, 'destroy'])->name('master-jasa.destroy');

// ── Master Part ──────────────────────────
Route::get('/master-part', [MasterPartController::class, 'index'])->name('master-part.index');
Route::get('/master-part/data', [MasterPartController::class, 'data'])->name('master-part.data');
Route::post('/master-part', [MasterPartController::class, 'store'])->name('master-part.store');
Route::put('/master-part/{masterPart}', [MasterPartController::class, 'update'])->name('master-part.update');
Route::delete('/master-part/{masterPart}', [MasterPartController::class, 'destroy'])->name('master-part.destroy');

// ── Master Mekanik ───────────────────────
Route::get('/master-mekanik', [MasterMekanikController::class, 'index'])->name('master-mekanik.index');
Route::get('/master-mekanik/data', [MasterMekanikController::class, 'data'])->name('master-mekanik.data');
Route::post('/master-mekanik', [MasterMekanikController::class, 'store'])->name('master-mekanik.store');
Route::put('/master-mekanik/{masterMekanik}', [MasterMekanikController::class, 'update'])->name('master-mekanik.update');
Route::delete('/master-mekanik/{masterMekanik}', [MasterMekanikController::class, 'destroy'])->name('master-mekanik.destroy');

// ── Master Customer ──────────────────────
Route::get('/master-customer', [MasterCustomerController::class, 'index'])->name('master-customer.index');
Route::get('/master-customer/data', [MasterCustomerController::class, 'data'])->name('master-customer.data');
Route::post('/master-customer', [MasterCustomerController::class, 'store'])->name('master-customer.store');
Route::put('/master-customer/{masterCustomer}', [MasterCustomerController::class, 'update'])->name('master-customer.update');
Route::delete('/master-customer/{masterCustomer}', [MasterCustomerController::class, 'destroy'])->name('master-customer.destroy');

// ── Transaction: Form Service Advisor ────
Route::get('/form-sa', [FormSAController::class, 'index'])->name('form-sa.index');
Route::get('/form-sa/create', [FormSAController::class, 'create'])->name('form-sa.create');
Route::post('/form-sa', [FormSAController::class, 'store'])->name('form-sa.store');
Route::post('/form-sa/{id}/generate-wo', [FormSAController::class, 'generateWO'])->name('form-sa.generate-wo')
    ->where('id', '.*');

// ── Transaction: Work Order ────
Route::get('/work-order', [WorkOrderController::class, 'index'])->name('work-order.index');
Route::get('/work-order/{id}', [WorkOrderController::class, 'show'])->name('work-order.show')
    ->where('id', '.*');
Route::post('/work-order/{id}/add-jasa', [WorkOrderController::class, 'addJasa'])->name('work-order.add-jasa')
    ->where('id', '.*');
Route::post('/work-order/{id}/add-part', [WorkOrderController::class, 'addPart'])->name('work-order.add-part')
    ->where('id', '.*');
Route::post('/work-order/{id}/complete', [WorkOrderController::class, 'complete'])->name('work-order.complete')
    ->where('id', '.*');
