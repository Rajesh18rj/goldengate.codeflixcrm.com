<?php

use Illuminate\Support\Facades\Route;
use Webkul\Admin\Http\Controllers\Invoice\InvoiceController;

Route::controller(InvoiceController::class)->prefix('invoice')->group(function () {
    Route::get('', 'index')->name('admin.invoice.index');

    Route::get('create/{id?}', 'create')->name('admin.invoice.create');

    Route::post('create', 'store')->name('admin.invoice.store');

    Route::get('edit/{id?}', 'edit')->name('admin.invoice.edit');

    Route::put('edit/{id}', 'update')->name('admin.invoice.update');

    Route::get('print/{id?}', 'print')->name('admin.invoice.print');

    Route::delete('{id}', 'destroy')->name('admin.invoice.delete');

    Route::get('search', 'search')->name('admin.invoice.search');

    Route::post('mass-destroy', 'massDestroy')->name('admin.invoice.mass_delete');
});
