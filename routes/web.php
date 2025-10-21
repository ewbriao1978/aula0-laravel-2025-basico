<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyController;

//<form action="/envia_dados" method="post"> rota nova

Route::post('/envia_dados', [MyController::class, 'recebeDados']);

Route::get('/', [MyController::class, 'showIndex']);  
Route::get('/prof', [MyController::class, 'showMyView']);  


// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/prof', function () {
//     return view('briao');
// });


