<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthManager;
use App\Models\User;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\EventController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


// untuk akses
// http://127.0.0.1:8000/api/login

Route::post('/login', [AuthManager::class, "login"]);
// ->middleware('auth:sanctum');

Route::post('/register', [AuthManager::class, "register"]);

Route::post('/forgot-password', [AuthManager::class, 'forgotPassword']);

// ->middleware('auth:sanctum');

Route::post('/google-login', [GoogleAuthController::class, 'googleLogin']);

Route::apiResource('events', EventController::class);

// otomatis membuat 5 route RESTful lengkap dengan apiResource, yaitu:

// HTTP Method	URL	Action	Fungsi di Controller
// GET	/api/events	index	ambil semua event
// POST	/api/events	store	tambah event
// GET	/api/events/{id}	show	ambil 1 event
// PUT/PATCH	/api/events/{id}	update	ubah event
// DELETE	/api/events/{id}	destroy	hapus event

Route::middleware("auth:sanctum")->group(function (){
    Route::post('/list', function () {
        return User::all();
    });
});
