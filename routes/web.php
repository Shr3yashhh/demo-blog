<?php

use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return response()->json([
        "success" => true,
        "message" => "App is running!"
    ]);
});
