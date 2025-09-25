<?php

use App\Http\Controllers\ArticalController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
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
    ->group(function () {
        Route::apiResource("users", UserController::class);
    });


    // add auth middleware later
// Artical Routes
Route::middleware(["api"])
    ->apiResource("articals", ArticalController::class);

Route::middleware(["api"])
    ->prefix("users/profile")
    ->name("users.")
    ->group(function () {
        Route::post("/", [UserController::class, "profile"])
            ->name("profile");
    });

Route::middleware(["api"])
    ->prefix("articals/{artical}")
    ->name("articals.")
    ->group(function () {
        Route::prefix("comments")
            ->name("comments.")
            ->group(function () {
            Route::post("/", [CommentController::class, "store"])
                ->name("store");
            Route::get("/", [CommentController::class, "index"])
                ->name("index");
            Route::get("depth", [CommentController::class, "getDepthComment"])
                ->name("depth");
        });

        Route::post("like", [LikeController::class, "storeOrRemove"])
                ->name("like.storeOrRemove");
    });
