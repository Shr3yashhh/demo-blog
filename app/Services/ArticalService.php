<?php

namespace App\Services;

use App\Models\Tag;
use Illuminate\Support\Str;
use App\Repositories\Interfaces\TagRepositoryInterface;
use App\Repositories\Interfaces\ArticalRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticalService
{
    public function __construct(
        protected ArticalRepositoryInterface $articalRepository,
        protected TagRepositoryInterface $tagRepository,
    ) {
    }

    public function index(array $filterable): object
    {
        return $this->articalRepository->fetchAll($filterable, ["tags", "likes"]);
    }

    public function fetch(string $articalId): object
    {
        return $this->articalRepository->fetch($articalId, ["tags", "likes"]);
    }

    public function store(array $data): void
    {
        $data["user_id"] = '1';
        // $data["user_id"] = Auth::user()->id;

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

        $article = $this->articalRepository->store($data);

        $allTags = $this->tagRepository->getBy("slug", $slugs, multiple: true);
        $tagIds  = $allTags->pluck("id")->all();

        if (!empty($tagIds)) {
            $this->articalRepository->sync($article, "tags", $tagIds);
        }
    }

    public function update(array $data, string $articalId): void
    {
        $artical = $this->articalRepository->fetch($articalId);
        $hasNewFile = isset($data["cover_image"]) && $data["cover_image"] instanceof UploadedFile;
        $wantsRemoval = $data["remove_cover_image"] ?? false;

        if ($hasNewFile) {
            $newPath = $data["cover_image"]->store("covers", "public");
            $data["cover_image_path"] = $newPath;
            unset($data["cover_image"]);

            if (!empty($artical->cover_image_path)) {
                Storage::disk("public")->delete($artical->cover_image_path);
            }
        } elseif ($wantsRemoval) {
            if (!empty($artical->cover_image_path)) {
                Storage::disk("public")->delete($artical->cover_image_path);
            }
            $data["cover_image_path"] = null;
        } else {
            unset($data["cover_image"]);
            unset($data["remove_cover_image"]);
        }

        $artical = $this->articalRepository->update($data, $articalId);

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

            $this->articalRepository->sync($artical, "tags", $tagIds);
        }
    }

    public function delete(string $articalId): void
    {
        $artical = $this->articalRepository->fetch($articalId);
        if (!empty($artical->cover_image_path)) {
            Storage::disk("public")->delete($artical->cover_image_path);
        }
        $this->articalRepository->delete($articalId);
    }

    
}
