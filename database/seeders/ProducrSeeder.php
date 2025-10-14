<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProducrSeeder extends Seeder
{
    public function run()
    {
        \App\Models\Product::factory(10)->create();
    }
}
