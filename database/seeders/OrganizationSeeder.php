<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Building;
use App\Models\Organization;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('ru_RU');
        $count = (int) ($this->command->option('count') ?? 10);

        $buildings = Building::all();
        $activityIds = Activity::pluck('id')->toArray();

        if ($buildings->isEmpty()) {
            $this->command->warn('⚠️ Нет зданий. Сначала запусти BuildingSeeder.');
            return;
        }

        if (empty($activityIds)) {
            $this->command->warn('⚠️ Нет активностей. Сначала запусти ActivitySeeder.');
            return;
        }

        for ($i = 0; $i < $count; $i++) {
            $org = Organization::create([
                'name' => $faker->company,
                'phones' => [
                    $faker->phoneNumber,
                    $faker->phoneNumber,
                ],
                'building_id' => $buildings->random()->id,
            ]);

            // случайные активности (1–3)
            $org->activities()->attach(
                $faker->randomElements($activityIds, rand(1, 3))
            );
        }

        $this->command->info("✅ Добавлено {$count} организаций");
    }
}
