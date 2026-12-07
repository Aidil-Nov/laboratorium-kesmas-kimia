<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Urutan seeders mengikuti ketergantungan foreign key:
     * roles -> sample_categories -> parameters -> sample_category_parameters ->
     * customers -> users -> test_requests -> samples -> sample_test_parameters ->
     * verification_logs
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(SampleCategorySeeder::class);
        $this->call(ParameterSeeder::class);
        $this->call(SampleCategoryParameterSeeder::class);
        $this->call(CustomerSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(TestRequestSeeder::class);
        $this->call(SampleSeeder::class);
        $this->call(SampleTestParameterSeeder::class);
        $this->call(VerificationLogSeeder::class);
    }
}
