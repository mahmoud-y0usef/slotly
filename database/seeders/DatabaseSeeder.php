<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Classic haircut', 30, 150],
            ['Haircut and beard trim', 60, 250],
            ['Beard trim', 30, 100],
            ['Kids haircut', 30, 100],
        ] as [$name, $minutes, $price]) {
            Service::firstOrCreate(['name' => $name], ['minutes' => $minutes, 'price' => $price]);
        }
    }
}
