<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\InvoiceController;

Route::get('/', [InvoiceController::class, 'create']);
Route::post('/generate-invoice', [InvoiceController::class, 'generate'])->name('invoice.generate');
