<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Album;

class AlbumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        $faker = Faker::create();
        for ($i = 0; $i < 10; $i++) {
            $album = new Album;

            $album->album_name = $faker->words(3, true);
            $album->genre = $faker->randomElement(['kpop', 'jazz', 'pinoy']);
            $album->date_released = $faker->date('Y-m-d');
            $album->artist_id = $faker->randomElement([1, 3, 5]);
            $album->save();
        }
    }
}
