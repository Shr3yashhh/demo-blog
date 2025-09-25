<?php

use App\Http\Controllers\ArticalController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

// Route::get("/test", function () {
//     return response()->json([
//         "success" => true,
//         "message" => "asd is running!"
//     ]);
// });

// Auth Route
Route::middleware(["api"])
    ->prefix("auth")
    ->name("auth.")
    ->group(function () {
        Route::post("login", [AuthController::class, "login"])
            ->name("login");

        Route::middleware([
            "auth:api"
        ])->get("logout", [AuthController::class, "logout"])
            ->name("logout");

        // Route::post("forget/password", [ForgotPasswordController::class, "store"])
        //     ->name("forget-password.store")->middleware("throttle:6,1");
        // Route::post("reset/password", [ResetPasswordController::class, "store"])
        //     ->name("reset-password.store");
        // Route::middleware(["auth:api"])
        //     ->name("profile.")
        //     ->group(function () {
        //         Route::get("profile", [AccountController::class, "show"])
        //             ->name("show");
        //         Route::put("profile", [AccountController::class, "update"])
        //             ->name("update");
        //     }
        // );
    }
);

// User Routes

Route::middleware(["api"])
//     ->name("users.")
    ->group(function () {
        Route::apiResource("users", UserController::class);
    });

Route::middleware(["api"])
    ->apiResource("articals", ArticalController::class);
