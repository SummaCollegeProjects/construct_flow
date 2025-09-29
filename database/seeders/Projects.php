<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Projects extends Seeder
{
    public function run(): void
    {
        $cityIds = DB::table('cities')->pluck('id', 'name')->toArray();

        DB::table('projects')->insert([
            ['project_code' => 'PRJ-001', 'name' => 'Apartment Expansion', 'status' => 'on_hold', 'start_date' => '2024-09-07', 'city_id' => $cityIds['Rotterdam']],
            ['project_code' => 'PRJ-002', 'name' => 'Office Expansion', 'status' => 'cancelled', 'start_date' => '2024-03-30', 'city_id' => $cityIds['Utrecht']],
            ['project_code' => 'PRJ-003', 'name' => 'Hospital Build', 'status' => 'planned', 'start_date' => '2024-04-05', 'city_id' => $cityIds['Rotterdam']],
            ['project_code' => 'PRJ-004', 'name' => 'Office Expansion', 'status' => 'cancelled', 'start_date' => '2024-01-28', 'city_id' => $cityIds['Breda']],
            ['project_code' => 'PRJ-005', 'name' => 'Hospital Expansion', 'status' => 'completed', 'start_date' => '2024-08-13', 'city_id' => $cityIds['Breda']],
            ['project_code' => 'PRJ-006', 'name' => 'School Renovation', 'status' => 'planned', 'start_date' => '2024-06-12', 'city_id' => $cityIds['Groningen']],
            ['project_code' => 'PRJ-007', 'name' => 'Apartment Build', 'status' => 'on_hold', 'start_date' => '2024-06-08', 'city_id' => $cityIds['Den Haag']],
            ['project_code' => 'PRJ-008', 'name' => 'Office Build', 'status' => 'planned', 'start_date' => '2025-01-24', 'city_id' => $cityIds['Utrecht']],
            ['project_code' => 'PRJ-009', 'name' => 'Warehouse Build', 'status' => 'cancelled', 'start_date' => '2024-09-27', 'city_id' => $cityIds['Den Haag']],
            ['project_code' => 'PRJ-010', 'name' => 'Warehouse Renovation', 'status' => 'cancelled', 'start_date' => '2024-05-07', 'city_id' => $cityIds['Tilburg']],
        ]);
    }
}