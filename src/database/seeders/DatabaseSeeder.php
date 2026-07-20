<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            Mvp1OrganizationSeeder::class,
            Mvp1AccessSeeder::class,
            Mvp1OperationalCatalogSeeder::class,
            Mvp1HospitalitySeeder::class,
            Mvp1OperationsConfigurationSeeder::class,
        ]);
    }
}
