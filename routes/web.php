<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;

// Route::get('/', function () {
//     return view('welcome');
//     });

//    

Route::resource('invoices', InvoiceController::class);

Route::get(
    '/invoices/{invoice}/pdf',
    [InvoiceController::class, 'downloadPdf']
)->name('invoices.pdf');