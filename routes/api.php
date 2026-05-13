<?php

use App\Http\Controllers\Api\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ticket', [TicketController::class, 'ticket.users']);
Route::get('/ticket/{id}', [TicketController::class, 'ticket.user']);
