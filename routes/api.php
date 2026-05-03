<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VisualizationController;

Route::post('/visualizations', [VisualizationController::class, 'store']);
Route::get('/visualizations/{id}', [VisualizationController::class, 'show']);
Route::post('/gemini/test-image', [VisualizationController::class, 'testGemini']);
Route::get('/gemini/models', [VisualizationController::class, 'listGeminiModels']);
