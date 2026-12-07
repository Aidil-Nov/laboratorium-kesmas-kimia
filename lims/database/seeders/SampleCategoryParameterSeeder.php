<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SampleCategory;
use App\Models\Parameter;
use App\Models\SampleCategoryParameter;

class SampleCategoryParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = SampleCategory::all()->keyBy('code');
        $parameters = Parameter::all()->keyBy('code');

        $mappings = [
            // Air Minum
            ['category' => 'AIR-MINUM', 'parameter' => 'PH', 'unit' => null, 'comparison_type' => 'range', 'min_value' => 6.5, 'max_value' => 8.5, 'exact_value' => null, 'standard_label' => '6.5 - 8.5', 'tariff' => 75000, 'regulation_ref' => 'Permenkes RI No. 2/2023'],
            ['category' => 'AIR-MINUM', 'parameter' => 'TDS', 'unit' => 'mg/L', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 500, 'exact_value' => null, 'standard_label' => '≤ 500 mg/L', 'tariff' => 85000, 'regulation_ref' => 'Permenkes RI No. 2/2023'],
            ['category' => 'AIR-MINUM', 'parameter' => 'COLIFORM', 'unit' => 'MPN/100mL', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 0, 'exact_value' => null, 'standard_label' => '≤ 0 MPN/100mL', 'tariff' => 120000, 'regulation_ref' => 'Permenkes RI No. 2/2023'],
            ['category' => 'AIR-MINUM', 'parameter' => 'E_COLI', 'unit' => 'MPN/100mL', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 0, 'exact_value' => null, 'standard_label' => '≤ 0 MPN/100mL', 'tariff' => 150000, 'regulation_ref' => 'Permenkes RI No. 2/2023'],
            ['category' => 'AIR-MINUM', 'parameter' => 'FE', 'unit' => 'mg/L', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 0.3, 'exact_value' => null, 'standard_label' => '≤ 0.3 mg/L', 'tariff' => 90000, 'regulation_ref' => 'Permenkes RI No. 2/2023'],
            ['category' => 'AIR-MINUM', 'parameter' => 'NO3', 'unit' => 'mg/L', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 10, 'exact_value' => null, 'standard_label' => '≤ 10 mg/L', 'tariff' => 95000, 'regulation_ref' => 'Permenkes RI No. 2/2023'],
            // Air Bersih
            ['category' => 'AIR-BERSIH', 'parameter' => 'PH', 'unit' => null, 'comparison_type' => 'range', 'min_value' => 6.0, 'max_value' => 9.0, 'exact_value' => null, 'standard_label' => '6.0 - 9.0', 'tariff' => 70000, 'regulation_ref' => 'Permenkes RI No. 2/2023'],
            ['category' => 'AIR-BERSIH', 'parameter' => 'COLIFORM', 'unit' => 'MPN/100mL', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 1000, 'exact_value' => null, 'standard_label' => '≤ 1000 MPN/100mL', 'tariff' => 110000, 'regulation_ref' => 'Permenkes RI No. 2/2023'],
            ['category' => 'AIR-BERSIH', 'parameter' => 'ODOR', 'unit' => null, 'comparison_type' => 'exact', 'min_value' => null, 'max_value' => null, 'exact_value' => 'Tidak Berbau', 'standard_label' => 'Tidak Berbau', 'tariff' => 60000, 'regulation_ref' => 'Permenkes RI No. 2/2023'],
            // Limbah Domestik
            ['category' => 'LIMBAH-DOMESTIK', 'parameter' => 'PH', 'unit' => null, 'comparison_type' => 'range', 'min_value' => 6.0, 'max_value' => 9.0, 'exact_value' => null, 'standard_label' => '6.0 - 9.0', 'tariff' => 75000, 'regulation_ref' => 'PP RI No. 22/2021'],
            ['category' => 'LIMBAH-DOMESTIK', 'parameter' => 'COD', 'unit' => 'mg/L', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 100, 'exact_value' => null, 'standard_label' => '≤ 100 mg/L', 'tariff' => 130000, 'regulation_ref' => 'PP RI No. 22/2021'],
            ['category' => 'LIMBAH-DOMESTIK', 'parameter' => 'BOD', 'unit' => 'mg/L', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 50, 'exact_value' => null, 'standard_label' => '≤ 50 mg/L', 'tariff' => 130000, 'regulation_ref' => 'PP RI No. 22/2021'],
            ['category' => 'LIMBAH-DOMESTIK', 'parameter' => 'TSS', 'unit' => 'mg/L', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 100, 'exact_value' => null, 'standard_label' => '≤ 100 mg/L', 'tariff' => 100000, 'regulation_ref' => 'PP RI No. 22/2021'],
            // Limbah Fasyankes
            ['category' => 'LIMBAH-FASYANKES', 'parameter' => 'PH', 'unit' => null, 'comparison_type' => 'range', 'min_value' => 6.0, 'max_value' => 9.0, 'exact_value' => null, 'standard_label' => '6.0 - 9.0', 'tariff' => 80000, 'regulation_ref' => 'PP RI No. 22/2021'],
            ['category' => 'LIMBAH-FASYANKES', 'parameter' => 'COD', 'unit' => 'mg/L', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 100, 'exact_value' => null, 'standard_label' => '≤ 100 mg/L', 'tariff' => 140000, 'regulation_ref' => 'PP RI No. 22/2021'],
            ['category' => 'LIMBAH-FASYANKES', 'parameter' => 'BOD', 'unit' => 'mg/L', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 50, 'exact_value' => null, 'standard_label' => '≤ 50 mg/L', 'tariff' => 140000, 'regulation_ref' => 'PP RI No. 22/2021'],
            // Limbah Tanpa Baku Mutu
            ['category' => 'LIMBAH-NON-BM', 'parameter' => 'PH', 'unit' => null, 'comparison_type' => 'none', 'min_value' => null, 'max_value' => null, 'exact_value' => null, 'standard_label' => 'Tanpa Baku Mutu', 'tariff' => 50000, 'regulation_ref' => null],
            ['category' => 'LIMBAH-NON-BM', 'parameter' => 'TDS', 'unit' => 'mg/L', 'comparison_type' => 'none', 'min_value' => null, 'max_value' => null, 'exact_value' => null, 'standard_label' => 'Tanpa Baku Mutu', 'tariff' => 60000, 'regulation_ref' => null],
            // Kebisingan
            ['category' => 'KEBISINGAN', 'parameter' => 'NOISE', 'unit' => 'dB(A)', 'comparison_type' => 'max', 'min_value' => null, 'max_value' => 70, 'exact_value' => null, 'standard_label' => '≤ 70 dB(A)', 'tariff' => 200000, 'regulation_ref' => 'PP RI No. 22/2021'],
            // Emisi Genset
            ['category' => 'EMISI-GENSET', 'parameter' => 'ODOR', 'unit' => null, 'comparison_type' => 'exact', 'min_value' => null, 'max_value' => null, 'exact_value' => 'Tidak Berbau', 'standard_label' => 'Tidak Berbau', 'tariff' => 150000, 'regulation_ref' => 'PP RI No. 22/2021'],
        ];

        foreach ($mappings as $mapping) {
            $category = $categories->get($mapping['category']);
            $parameter = $parameters->get($mapping['parameter']);

            if (!$category || !$parameter) {
                continue;
            }

            SampleCategoryParameter::updateOrCreate(
                [
                    'sample_category_id' => $category->id,
                    'parameter_id' => $parameter->id,
                ],
                [
                    'unit' => $mapping['unit'],
                    'comparison_type' => $mapping['comparison_type'],
                    'min_value' => $mapping['min_value'],
                    'max_value' => $mapping['max_value'],
                    'exact_value' => $mapping['exact_value'],
                    'standard_label' => $mapping['standard_label'],
                    'tariff' => $mapping['tariff'],
                    'regulation_ref' => $mapping['regulation_ref'],
                    'is_active' => true,
                ]
            );
        }
    }
}