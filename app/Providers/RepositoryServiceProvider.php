<?php

namespace App\Providers;

use App\Repositories\ArticleRepository;
use App\Repositories\CommentRepository;
use App\Repositories\Interfaces\ArticleRepositoryInterface;
use App\Repositories\Interfaces\CommentRepositoryInterface;
use App\Repositories\Interfaces\LikeRepositoryInterface;
use App\Repositories\Interfaces\TagRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\LikeRepository;
use App\Repositories\TagRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            abstract: UserRepositoryInterface::class,
            concrete: UserRepository::class
        );

        $this->app->bind(
            abstract: ArticleRepositoryInterface::class,
            concrete: ArticleRepository::class
        );

        $this->app->bind(
            abstract: TagRepositoryInterface::class,
            concrete: TagRepository::class
        );

        $this->app->bind(
            abstract: CommentRepositoryInterface::class,
            concrete: CommentRepository::class
        );

        $this->app->bind(
            abstract: LikeRepositoryInterface::class,
            concrete: LikeRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
