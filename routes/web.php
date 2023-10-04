<?php

use App\Http\Controllers\clusterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('createCluster');
});
route::get('/',[clusterController::class, 'all']);
route::get('/liste',[clusterController::class, 'read']);
// Route::get('/get-communes-arrondissements-villages/{departement_id}', 'clusterController@getCommunesArrondissementsVillages');
route::post('/',[clusterController::class, 'sendCluster'])->name('sendCluster');

Route::get('/communes/{departement}', [clusterController::class, 'getByDepartement']);
// Route::post('/getCommunes/{departement_id}', [clusterController::class, 'getCommunes'])->name('getCommunes');
// Route::post('/getArrondissements', [clusterController::class,'getArrondissements'])->name('getArrondissements');
// Route::post('/getVillages', [clusterController::class, 'getVillages' ])->name('getVillages');
