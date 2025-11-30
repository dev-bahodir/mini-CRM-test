<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminTicketController;

Route::middleware(['custom.auth','role:admin'])->group(function () {
    Route::get('/admin/tickets', [AdminTicketController::class, 'index']);
    Route::patch('/admin/tickets/{id}/status', [AdminTicketController::class, 'updateStatus']);
});
