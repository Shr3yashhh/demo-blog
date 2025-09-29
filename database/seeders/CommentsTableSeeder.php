<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        $userIds = DB::table("users")->pluck("id")->all();
        $articleIds = DB::table("articles")->pluck("id")->all();
        if (empty($userIds) || empty($articleIds)) return;

        $topLevelRows = [];
        $replyRows = [];

        foreach ($articleIds as $aid) {
            $topCount = random_int(3, 7);
            $parentIds = [];

            for ($i = 0; $i < $topCount; $i++) {
                $created = $faker->dateTimeBetween("-4 months", "now");
                $topLevelRows[] = [
                    "user_id" => $faker->randomElement($userIds),
                    "article_id" => $aid,
                    "body" => $faker->sentences(mt_rand(1, 3), true),
                    "depth" => 0,
                    "parent_id" => null,
                    "created_at" => $created,
                    "updated_at" => $created,
                ];
            }
        }
        foreach (array_chunk($topLevelRows, 1000) as $chunk) {
            DB::table("comments")->insert($chunk);
        }

        $topByArticle = DB::table("comments")
            ->whereNull("parent_id")
            ->get()
            ->groupBy("article_id");

        $secondWave = [];
        foreach ($topByArticle as $aid => $parents) {
            foreach ($parents as $parent) {
                $replyCount = random_int(0, 3);
                for ($i = 0; $i < $replyCount; $i++) {
                    $created = now()->subDays(random_int(0, 100));
                    $reply = [
                        "user_id" => collect($userIds)->random(),
                        "article_id" => $aid,
                        "body" => $faker->sentences(mt_rand(1, 2), true),
                        "depth" => 1,
                        "parent_id" => $parent->id,
                        "created_at" => $created,
                        "updated_at" => $created,
                    ];
                    $replyRows[] = $reply;
                    $secondWave[] = $reply;
                }
            }
        }

        foreach (array_chunk($replyRows, 1000) as $chunk) {
            DB::table("comments")->insert($chunk);
        }

        $depth1Inserted = DB::table("comments")
            ->where("depth", 1)
            ->pluck("id", "id")
            ->keys()
            ->all();

        $depth2Rows = [];
        foreach ($depth1Inserted as $pid) {
            if (random_int(0, 1)) {
                $created = now()->subDays(random_int(0, 90));
                $articleId = DB::table("comments")->where("id", $pid)->value("article_id");
                $depth2Rows[] = [
                    "user_id" => collect($userIds)->random(),
                    "article_id" => $articleId,
                    "body" => $faker->sentence(),
                    "depth" => 2,
                    "parent_id" => $pid,
                    "created_at" => $created,
                    "updated_at" => $created,
                ];
            }
        }

        foreach (array_chunk($depth2Rows, 1000) as $chunk) {
            DB::table("comments")->insert($chunk);
        }
    }
}
