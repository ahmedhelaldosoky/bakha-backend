<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RadiusApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// RADIUS API endpoints (for external integrations)
Route::prefix('radius')->group(function () {
    Route::post('/authorize', [RadiusApiController::class, 'authorize']);
    Route::post('/accounting', [RadiusApiController::class, 'accounting']);
    Route::get('/check-user/{username}', [RadiusApiController::class, 'checkUser']);
});
