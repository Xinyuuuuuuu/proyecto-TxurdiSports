<?php

use App\Http\Controllers\ChampionshipController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ChampionshipController::class, 'home']);

//-------------CRUD Championships--------------//
//read 
Route::get('/championships', [ChampionshipController::class, 'index']);
//create
Route::get('/championships/create', [ChampionshipController::class, 'create']);
Route::post('/championships', [ChampionshipController::class, 'store']);
//update
Route::get('/championships/{id}/edit', [ChampionshipController::class, 'edit']);
Route::post('/championships/{id}/update', [ChampionshipController::class, 'update']);
//delete
Route::post('/championships/{id}/delete', [ChampionshipController::class, 'delete']);
//show
Route::get('/championships/{id}', [ChampionshipController::class, 'show']);

//-------------CRUD Teams--------------//
// read
Route::get('/teams', [TeamController::class, 'index']);
// create
Route::get('/teams/create', [TeamController::class, 'create']);
Route::post('/teams', [TeamController::class, 'store']);
// update
Route::get('/teams/{id}/edit', [TeamController::class, 'edit']);
Route::post('/teams/{id}/update', [TeamController::class, 'update']);
// delete
Route::post('/teams/{id}/delete', [TeamController::class, 'delete']);
// show
Route::get('/teams/{id}', [TeamController::class, 'show']);