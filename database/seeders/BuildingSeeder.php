<?php

namespace Database\Seeders;

use App\Models\Building;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('ru_RU');
        $count = (int) ($this->command->option('count') ?? 5);

        for ($i = 0; $i < $count; $i++) {
            Building::create([
                'address' => $faker->address,
                'latitude' => $faker->latitude,
                'longitude' => $faker->longitude,
            ]);
        }

        $this->command->info("✅ Добавлено {$count} зданий");
    }
}
