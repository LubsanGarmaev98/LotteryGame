<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LotteryGameMatchUserController;
use App\Modules\LotteryGame\Http\Controllers\LotteryGameController;
use App\Modules\LotteryGame\Http\Controllers\LotteryGameMatch\LotteryGameMatchController;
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

Route::group([
    'middleware' => 'jwt.auth',
], function ($router) {

    Route::middleware('isAdmin')->post('/lottery_game_matches', [LotteryGameMatchController::class, 'store']);
    Route::middleware('isAdmin')->put('/lottery_game_matches/{id}', [LotteryGameMatchController::class, 'update']);

    Route::post('/lottery_game_match_users', [LotteryGameMatchUserController::class, 'store']);
});

Route::get('/lottery_games', [LotteryGameController::class, 'showAll']);
Route::get('/lottery_game_matches', [LotteryGameController::class, 'showById']);
