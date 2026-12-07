<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SampleCategory;

class SampleCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['code' => 'AIR-MINUM', 'name' => 'Air Minum', 'has_quality_standard' => true, 'description' => 'Air minum layak konsumsi.', 'is_active' => true],
            ['code' => 'AIR-BERSIH', 'name' => 'Air Bersih / Hygiene Sanitasi', 'has_quality_standard' => true, 'description' => 'Air bersih untuk kebersihan dan sanitasi.', 'is_active' => true],
            ['code' => 'SUNGAI-K1', 'name' => 'Air Sungai Kelas 1', 'has_quality_standard' => true, 'description' => 'Air sungai kelas 1.', 'is_active' => true],
            ['code' => 'SUNGAI-K2', 'name' => 'Air Sungai Kelas 2', 'has_quality_standard' => true, 'description' => 'Air sungai kelas 2.', 'is_active' => true],
            ['code' => 'SUNGAI-K3', 'name' => 'Air Sungai Kelas 3', 'has_quality_standard' => true, 'description' => 'Air sungai kelas 3.', 'is_active' => true],
            ['code' => 'LIMBAH-FASYANKES', 'name' => 'Air Limbah Fasyankes', 'has_quality_standard' => true, 'description' => 'Air limbah fasilitas kesehatan.', 'is_active' => true],
            ['code' => 'LIMBAH-DOMESTIK', 'name' => 'Air Limbah Domestik', 'has_quality_standard' => true, 'description' => 'Air limbah domestik.', 'is_active' => true],
            ['code' => 'LIMBAH-DRAINASE', 'name' => 'Air Limbah Drainase', 'has_quality_standard' => true, 'description' => 'Air limbah drainase.', 'is_active' => true],
            ['code' => 'LIMBAH-MEDIA', 'name' => 'Air Limbah Media Air', 'has_quality_standard' => true, 'description' => 'Air limbah media air.', 'is_active' => true],
            ['code' => 'LIMBAH-PENYIRAMAN', 'name' => 'Air Limbah Penyiraman', 'has_quality_standard' => true, 'description' => 'Air limbah penyiraman.', 'is_active' => true],
            ['code' => 'LIMBAH-OLITRAP', 'name' => 'Air Limbah Oli Trap', 'has_quality_standard' => true, 'description' => 'Air limbah oli trap.', 'is_active' => true],
            ['code' => 'LIMBAH-SPBU', 'name' => 'Air Limbah SPBU', 'has_quality_standard' => true, 'description' => 'Air limbah SPBU.', 'is_active' => true],
            ['code' => 'LIMBAH-NON-BM', 'name' => 'Air Limbah Tanpa Baku Mutu', 'has_quality_standard' => false, 'description' => 'Air limbah tanpa baku mutu.', 'is_active' => true],
            ['code' => 'LIMBAH-PERIKANAN', 'name' => 'Air Limbah Hasil Perikanan', 'has_quality_standard' => true, 'description' => 'Air limbah hasil perikanan.', 'is_active' => true],
            ['code' => 'LIMBAH-TAMBANG-BAUKSIT', 'name' => 'Air Limbah Penambangan Bauksit', 'has_quality_standard' => true, 'description' => 'Air limbah penambangan bauksit.', 'is_active' => true],
            ['code' => 'LIMBAH-CUCI-BAUKSIT', 'name' => 'Air Limbah Pencucian Bauksit', 'has_quality_standard' => true, 'description' => 'Air limbah pencucian bauksit.', 'is_active' => true],
            ['code' => 'KEBISINGAN', 'name' => 'Kebisingan Lingkungan', 'has_quality_standard' => true, 'description' => 'Tingkat kebisingan lingkungan.', 'is_active' => true],
            ['code' => 'LINGKUNGAN-KERJA', 'name' => 'Lingkungan Kerja', 'has_quality_standard' => true, 'description' => 'Parameter lingkungan kerja.', 'is_active' => true],
            ['code' => 'EMISI-GENSET', 'name' => 'Emisi Genset', 'has_quality_standard' => true, 'description' => 'Emisi gas buang genset.', 'is_active' => true],
            ['code' => 'UDARA-AMBIEN', 'name' => 'Udara Ambien', 'has_quality_standard' => true, 'description' => 'Kualitas udara ambien.', 'is_active' => true],
            ['code' => 'AIR-HEMODIALISIS', 'name' => 'Air Hemodialisis / RO', 'has_quality_standard' => true, 'description' => 'Air hemodialisis / RO.', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            SampleCategory::updateOrCreate(
                ['code' => $category['code']],
                $category
            );
        }
    }
}