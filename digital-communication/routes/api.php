<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UssdRouterController;

Route::post('/ussd', [UssdRouterController::class, 'handle']);