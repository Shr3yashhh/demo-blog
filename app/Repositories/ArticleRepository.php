<?php

namespace App\Repositories;

use App\Models\Article;
use App\Repositories\Interfaces\ArticleRepositoryInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ArticleRepository extends BaseRepository implements ArticleRepositoryInterface
{
    public function __construct(
        protected Article $article
    ) {
        $this->model = $article;

        parent::__construct();
    }

    public function fetchAllArticle(array $filterable = [], array $with = []): object
    {
        $rows = $this->model::with($with)
            ->withCount([
                "likes as like_count",
                "comments as comment_count" => fn ($query) => $query->whereNull("parent_id"),
            ])
            ->when(Auth::user(), function ($query) {
                $userId = Auth::id();
                // Use withCount with the alias "my_like"
                $query->withCount([
                    "likes as my_like" => fn ($likeQ) => $likeQ->where("user_id", $userId),
                ]);
            })->when(!empty($filterable["tags"]), function ($query) use ($filterable) {
                $slugs = collect(explode(",", (string) $filterable["tags"]))
                    ->map(fn ($slug) => trim($slug))
                    ->filter()
                    ->unique()
                    ->values();

                if ($slugs->isNotEmpty()) {
                    $query->whereHas("tags", fn ($t) => $t->whereIn("tags.slug", $slugs));
                }
            })
            ->orderByDesc("created_at");

        return $this->getFiltered($rows, $filterable);
    }

    public function fetchArticle(string $articleId, array $with = []): Article
    {
        $table  = $this->model->getTable();
        $userId = Auth::guard('api')->id();

        $query = $this->model::query()
            ->select("{$table}.*")
            ->with($with)
            ->withCount([
                'likes as like_count' => fn ($q) => $q->where('is_like', true),
                'comments as comment_count' => fn ($q) => $q->whereNull('parent_id'),
            ])
            ->when($userId, function ($q) use ($userId) {
                $q->withExists([
                    'likes as my_like' => fn ($l) => $l->where('user_id', $userId)
                        ->where('is_like', true),
                ]);
            }, function ($q) {
                $q->addSelect(['my_like' => DB::raw('false')]);
            })
            ->whereKey($articleId);

        $row = $query->firstOrFail();

        $row->setAttribute('my_like', (bool) $row->getAttribute('my_like'));

        return $row;

    }


    public function fetchAllArticleWithComments(array $filterable = [], array $with = []): object
    {
        $rows = $this->model::with(['comments' => function ($query) {
            $query->whereNull('parent_id');
        }])->orderBy('created_at', 'desc');

        return $this->getFiltered($rows, $filterable);
    }
}
