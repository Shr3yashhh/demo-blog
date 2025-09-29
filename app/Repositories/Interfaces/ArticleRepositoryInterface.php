<?php

namespace App\Repositories\Interfaces;

use App\Models\Article;

interface ArticleRepositoryInterface extends BaseRepositoryInterface
{
    public function fetchAllArticle(array $filterable = [], array $with = []): object;

    public function fetchArticle(string $articleId, array $with = []): Article;
}
