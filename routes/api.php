<?php

use Illuminate\Http\Request;
use App\Models\League;
use App\Models\Standing;
use App\Models\FootballMatch;
use App\Http\Controllers\Site\SportsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


/* Route::get('/leagues', function () {
    return League::select('id', 'name', 'country', 'logo')->get();
});

Route::get('/leagues/{id}/matches', function ($id) {
    return FootballMatch::where('league_id', $id)->get();
});

Route::get('/leagues/{id}/standings', function ($id) {
    return Standing::where('league_id', $id)->orderBy('points', 'desc')->get();
}); */

Route::get('/leagues/{leagueId}/matches', [SportsController::class, 'matches']);
Route::get('/leagues', function () {
    return League::select('id', 'name', 'country', 'logo')->get();
});

Route::get('/leagues/{leagueId}/matches', [SportsController::class, 'matches']);
Route::get('/leagues/{leagueId}/standings', [SportsController::class, 'standings']);
