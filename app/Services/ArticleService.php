<?php

namespace App\Services;

use App\Facades\CheckAuthorization;
use App\Models\Article;
use Illuminate\Support\Str;
use App\Repositories\Interfaces\TagRepositoryInterface;
use App\Repositories\Interfaces\ArticleRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ArticleService
{
    public function __construct(
        protected ArticleRepositoryInterface $articleRepository,
        protected TagRepositoryInterface $tagRepository,
    ) {
    }

    public function index(array $filterable): object
    {
        return $this->articleRepository->fetchAllArticle($filterable, ["tags", "author"]);
    }

    public function fetch(string $articleId): Article
    {
        return $this->articleRepository->fetchArticle($articleId, ["tags", "author"]);
    }

    public function store(array $data): Article
    {
        $data["user_id"] = auth()->user()->id;

        if (!empty($data['cover_image']) && $data['cover_image'] instanceof UploadedFile) {
            $path = $data['cover_image']->store('covers', 'public');
            $data['cover_image_path'] = $path;
            unset($data['cover_image']);
        }

        $normalizedTags = collect($data["tags"] ?? [])
            ->map(fn ($tag) => trim((string) $tag))
            ->filter()
            ->map(fn ($label) => ["name" => $label, "slug" => Str::slug($label)])
            ->unique("slug")
            ->values();

        $slugs = $normalizedTags->pluck("slug")->all();

        $existing = $this->tagRepository->getBy("slug", $slugs, multiple: true);
        $existingBySlug = $existing->keyBy("slug");

        $toCreate = $normalizedTags
            ->reject(fn ($tag) => $existingBySlug->has($tag["slug"]))
            ->map(fn ($tag) => [
                "name"       => $tag["name"],
                "slug"       => $tag["slug"],
                "created_at" => now(),
            ])
            ->values();

        if ($toCreate->isNotEmpty()) {
            $this->tagRepository->insert($toCreate->all());
        }

        $article = $this->articleRepository->store($data);

        $allTags = $this->tagRepository->getBy("slug", $slugs, multiple: true);
        $tagIds  = $allTags->pluck("id")->all();

        if (!empty($tagIds)) {
            $this->articleRepository->sync($article, "tags", $tagIds);
        }

        return $article;
    }

    public function update(array $data, string $articleId): void
    {
        $article = CheckAuthorization::handle($articleId, "article", auth()?->user()?->id);
        $hasNewFile = isset($data["cover_image"]) && $data["cover_image"] instanceof UploadedFile;
        $wantsRemoval = $data["remove_cover_image"] ?? false;

        if ($hasNewFile) {
            $newPath = $data["cover_image"]->store("covers", "public");
            $data["cover_image_path"] = $newPath;
            unset($data["cover_image"]);

            if (!empty($article->cover_image_path)) {
                Storage::disk("public")->delete($article->cover_image_path);
            }
        } elseif ($wantsRemoval) {
            if (!empty($article->cover_image_path)) {
                Storage::disk("public")->delete($article->cover_image_path);
            }
            $data["cover_image_path"] = null;
        } else {
            unset($data["cover_image"]);
            unset($data["remove_cover_image"]);
        }

        $article = $this->articleRepository->update($data, $articleId);

        if (array_key_exists("tags", $data)) {
            $normalized = collect($data["tags"] ?? [])
                ->map(fn($t) => trim((string)$t))
                ->filter()
                ->map(fn($label) => [
                    "name" => $label,
                    "slug" => Str::slug($label)
                    ])
                ->unique("slug")
                ->values();

            $slugs = $normalized->pluck("slug")->all();

            if ($slugs) {
                $existing = $this->tagRepository->getBy("slug", $slugs, multiple: true)->keyBy("slug");
                $toCreate = $normalized
                    ->reject(fn($tag) => $existing->has($tag["slug"]))
                    ->map(fn($tag) => [
                        "name" => $tag["name"],
                        "slug" => $tag["slug"],
                        "created_at"=>now()
                    ])->values();

                if ($toCreate->isNotEmpty()) {
                    $this->tagRepository->insert($toCreate->all());
                }

                $tagIds = $this->tagRepository->getBy("slug", $slugs, multiple: true)->pluck("id")->all();
            } else {
                $tagIds = [];
            }

            $this->articleRepository->sync($article, "tags", $tagIds);
        }
    }

    public function delete(string $articleId): void
    {
        $article = CheckAuthorization::handle($articleId, "article", auth()?->user()?->id);
        if (!empty($article->cover_image_path)) {
            Storage::disk("public")->delete($article->cover_image_path);
        }
        $this->articleRepository->delete($articleId);
    }
}
