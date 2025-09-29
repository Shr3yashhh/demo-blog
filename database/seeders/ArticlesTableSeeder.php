<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArticlesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create();

        $userIds = DB::table("users")->pluck("id")->all();
        if (empty($userIds)) return;

        $total = random_int(60, 100);
        $rows = [];

        for ($i = 0; $i < $total; $i++) {
            $created = $faker->dateTimeBetween("-6 months", "now");
            $rows[] = [
                "user_id" => $faker->randomElement($userIds),
                "title" => $faker->sentence(mt_rand(3, 8)),
                "body" => $faker->paragraphs(mt_rand(4, 10), true),
                "cover_image_path" => $faker->boolean(35) ? ("covers/".$faker->uuid.".jpg") : null,
                "created_at" => $created,
                "updated_at" => $created,
            ];
        }

        DB::table("articles")->insert($rows);
    }
}
