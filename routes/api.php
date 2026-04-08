<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\AuthController;
Route::get('/user', function (Request $request) 

{
return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('jobs', [JobController::class, 'index']);
    Route::post('jobs', [JobController::class, 'add_job']);
    Route::get('jobs/{id}', [JobController::class, 'show']);
    Route::put('jobs/{id}', [JobController::class, 'update']);
    Route::delete('jobs/{id}', [JobController::class, 'destroy']);
    Route::get('jobs-aggregate', [JobController::class, 'aggregate']);

    Route::post('candidates', [CandidateController::class, 'add_candidate']);
    Route::get('candidates', [CandidateController::class, 'index']);
    Route::get('candidates/{id}', [CandidateController::class, 'show']);
    Route::put('candidates/{id}', [CandidateController::class, 'update']);
    Route::delete('candidates/{id}', [CandidateController::class, 'destroy']);
    Route::get('fetch_candidate_job', [CandidateController::class, 'fetch_candidate_job']);
});
