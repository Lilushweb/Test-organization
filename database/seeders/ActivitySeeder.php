<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $food = Activity::create(['name' => 'Еда']);
        $auto = Activity::create(['name' => 'Автомобили']);

        $meat = Activity::create(['name' => 'Мясная продукция', 'parent_id' => $food->id]);
        $milk = Activity::create(['name' => 'Молочная продукция', 'parent_id' => $food->id]);

        $trucks = Activity::create(['name' => 'Грузовые', 'parent_id' => $auto->id]);
        $cars = Activity::create(['name' => 'Легковые', 'parent_id' => $auto->id]);

        Activity::create(['name' => 'Запчасти', 'parent_id' => $cars->id]);
        Activity::create(['name' => 'Аксессуары', 'parent_id' => $cars->id]);

        $this->command->info('✅ Структура активностей создана');
    }
}
