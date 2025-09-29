<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LikesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userIds = DB::table('users')->pluck('id')->all();
        $articleIds = DB::table('articles')->pluck('id')->all();
        if (empty($userIds) || empty($articleIds)) return;

        $pairs = [];
        $rows  = [];

        // Target about 2–6 likes per article
        foreach ($articleIds as $aid) {
            $likeCount = random_int(2, 6);
            $chosenUsers = collect($userIds)->random(min($likeCount, count($userIds)));
            foreach ($chosenUsers as $uid) {
                $key = $uid.'-'.$aid;
                if (isset($pairs[$key])) continue;
                $pairs[$key] = true;

                $created = now()->subDays(random_int(0, 120));
                $rows[] = [
                    'user_id' => $uid,
                    'article_id' => $aid,
                    'is_like' => 1,
                    'created_at' => $created,
                    'updated_at' => $created,
                ];
            }
        }

        foreach (array_chunk($rows, 1000) as $chunk) {
            DB::table('likes')->insert($chunk);
        }
    }
}
