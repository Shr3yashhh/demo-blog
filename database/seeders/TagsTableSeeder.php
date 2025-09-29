<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TagsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create();
        $names = collect();

        while ($names->count() < 15) {
            $label = ucfirst($faker->unique()->word());
            $names->push($label);
        }

        $rows = $names->map(function ($name) {
            return [
                'name' => $name,
                'slug' => Str::slug($name),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->all();

        DB::table('tags')->insert($rows);
    }
}
