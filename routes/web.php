<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResidentController;

Route::resource('residents', ResidentController::class);