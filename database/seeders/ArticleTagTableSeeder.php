<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArticleTagTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articleIds = DB::table("articles")->pluck("id")->all();
        $tagIds = DB::table("tags")->pluck("id")->all();
        if (empty($articleIds) || empty($tagIds)) return;

        $rows = [];
        foreach ($articleIds as $articleId) {
            $count = random_int(2, 5);
            $selected = collect($tagIds)->random($count);
            foreach ($selected as $tagId) {
                $rows[] = [
                    "article_id" => $articleId,
                    "tag_id" => $tagId,
                ];
            }
        }

        // Avoid duplicates for composite PK
        $rows = collect($rows)->unique(fn ($row) => $row["article_id"]."-".$row["tag_id"])->values()->all();

        // Chunk to prevent large single insert issues
        foreach (array_chunk($rows, 1000) as $chunk) {
            DB::table("article_tag")->insert($chunk);
        }
    }
}
