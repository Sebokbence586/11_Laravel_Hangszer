<?php
use App\Http\Controllers\InstrumentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

//endpoint
Route::get('/x', function(){
    return 'API';
});

//Endpoint készítés
Route::get('instrument', [InstrumentController::class, 'index']);
Route::get('instrument/{id}', [InstrumentController::class, 'show']);
Route::post('instrument', [InstrumentController::class, 'store']);
Route::delete('instrument/{id}', [InstrumentController::class, 'destroy']);
Route::patch('instrument/{id}', [InstrumentController::class, 'update']);