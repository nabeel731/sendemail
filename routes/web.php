<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', [ContactController::class, 'contactUs']);
Route::post('/contactus', [ContactController::class, 'sendemail']);
