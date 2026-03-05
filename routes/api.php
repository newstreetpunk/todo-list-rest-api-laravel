<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// API
Route::apiResource('tasks', TaskController::class)->except('create', 'edit');
