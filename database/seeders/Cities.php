<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Cities extends Seeder
{
    public function run(): void
    {
        $cities = ['Rotterdam', 'Utrecht', 'Breda', 'Groningen', 'Den Haag', 'Tilburg'];
        foreach ($cities as $name) {
            DB::table('cities')->updateOrInsert(['name' => $name], []);
        }
    }
}