<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LevelController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('public.welcome');
});

Route::get('/cgu', function () {
    return view('public.cgu');
});

Route::get('/politique', function () {
    return view('public.politique');
});

Auth::routes();

Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
Route::get('/home', function () {
    return redirect('/dashboard');
});

Route::get('/l/{level}', [LevelController::class, 'level']);

Route::get('/l/{level}/c', [LevelController::class, 'levelCourses']);
Route::get('/l/{level}/c/{course}', [LevelController::class, 'levelCourse']);

Route::get('/l/{level}/d', [LevelController::class, 'levelDiaporamas']);
Route::get('/l/{level}/d/{diaporama}', [LevelController::class, 'levelDiaporama']);

Route::get('/l/{level}/g', [LevelController::class, 'levelGames']);
Route::get('/l/{level}/g/{game}', [LevelController::class, 'levelGame']);

Route::get('/e', [LevelController::class, 'escoltar']);
Route::get('/v', [LevelController::class, 'veure']);
Route::get('/b', [LevelController::class, 'bonus']);
Route::get('/m', [LevelController::class, 'map']);

Route::get('/mapa/{level}', [LevelController::class, 'levelMapa']);

Route::get('/v/{index}', [LevelController::class, 'video']);


Route::post('/r', [LevelController::class, 'gameResultat']);