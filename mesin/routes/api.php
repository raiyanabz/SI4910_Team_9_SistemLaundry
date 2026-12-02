<?php

use App\Http\Controllers\Api\MesinApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('mesins', MesinApiController::class)
    ->names('api.mesins');
