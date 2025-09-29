<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

// Auth Route
Route::middleware(["api"])
    ->prefix("auth")
    ->name("auth.")
    ->group(function () {
        Route::post("login", [AuthController::class, "login"])
            ->name("login");

        Route::middleware([
            "api",
            "auth",
        ])->get("logout", [AuthController::class, "logout"])
            ->name("logout");
    }
);

// User Routes

Route::middleware(["api"])
    ->group(function () {
        Route::apiResource("users", UserController::class);
    });

Route::middleware(["api"])
    ->get("tags", [TagController::class, "index"])
    ->name("tags.fetch");

// Article Routes
Route::middleware(['api', 'user'])->group(function () {
    Route::apiResource('articles', ArticleController::class)
        ->only(['index', 'show']);

    Route::middleware(['auth'])->group(function () {
        Route::apiResource('articles', ArticleController::class)
            ->except(['index', 'show']);
    });
});

Route::middleware(["api", "auth"])
    ->prefix("profile")
    ->name("users.")
    ->group(function () {
        Route::get("/", [UserController::class, "profile"])
            ->name("profile");
    });

Route::middleware(["api", "auth"])
    ->prefix("articles/{article}")
    ->name("articles.")
    ->group(function () {
        Route::prefix("comments")
            ->name("comments.")
            ->group(function () {
            Route::post("/", [CommentController::class, "store"])
                ->name("store");
            Route::get("/", [CommentController::class, "index"])
                ->name("index")
                ->withoutMiddleware("auth");
            Route::get("{comment}/depth", [CommentController::class, "getDepthComment"])
                ->name("depth")
                ->withoutMiddleware("auth");
        });

        Route::post("likes", [LikeController::class, "storeOrRemove"])
                ->name("like.storeOrRemove");
    });
