<?php

use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

// GET All Events
Route::get('/events', [EventController::class, 'getEvents']);

// Get Single Event (e.g. /events/1)
Route::get('events/{id}', [EventController::class], 'show');

// Create New Event
Route::post('/events', [EventController::class, 'store']);

// Delete Event
Route::delete('/events/{id}', [EventController::class, 'destroy']);