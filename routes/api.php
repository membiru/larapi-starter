<?php

use App\Http\Controllers\Api\ExampleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Health Check
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is running',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// Example API Routes
Route::prefix('examples')->group(function () {
    Route::get('/', [ExampleController::class, 'index']);
    Route::post('/', [ExampleController::class, 'store']);
    Route::get('/{id}', [ExampleController::class, 'show']);
    Route::put('/{id}', [ExampleController::class, 'update']);
    Route::delete('/{id}', [ExampleController::class, 'destroy']);

    // Additional examples
    Route::get('/paginated/list', [ExampleController::class, 'paginated']);
    Route::get('/error/example', [ExampleController::class, 'error']);
    Route::get('/unauthorized/example', [ExampleController::class, 'unauthorized']);
});

// Alternative: Using apiResource for RESTful routes
// Route::apiResource('examples', ExampleController::class);

/*
|--------------------------------------------------------------------------
| Authenticated Routes Example (uncomment when using authentication)
|--------------------------------------------------------------------------
|
| Route::middleware('auth:sanctum')->group(function () {
|     Route::get('/user', function (Request $request) {
|         return response()->json([
|             'success' => true,
|             'data' => $request->user(),
|         ]);
|     });
| });
|
*/
