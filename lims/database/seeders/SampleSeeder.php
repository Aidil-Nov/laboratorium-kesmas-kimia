<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sample;
use App\Models\TestRequest;
use App\Models\SampleCategory;

class SampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $requests = TestRequest::all()->keyBy('fpps_number');
        $categories = SampleCategory::all()->keyBy('code');

        $samples = [
            [
                'fpps_number' => 'FPPS-2026-0001',
                'category_code' => 'AIR-MINUM',
                'sample_code' => 'SMP-2026-0001',
                'sample_label' => 'Titik 1 - Air Minum PDAM',
                'condition_notes' => 'Warna benar, tidak berbau.',
                'status' => 'approved',
            ],
            [
                'fpps_number' => 'FPPS-2026-0002',
                'category_code' => 'LIMBAH-DOMESTIK',
                'sample_code' => 'SMP-2026-0002',
                'sample_label' => 'Titik 1 - Limbah Domestik RSUD',
                'condition_notes' => 'Berwarna kekuningan, berbau.',
                'status' => 'pending_kasi',
            ],
            [
                'fpps_number' => 'FPPS-2026-0002',
                'category_code' => 'LIMBAH-DOMESTIK',
                'sample_code' => 'SMP-2026-0003',
                'sample_label' => 'Titik 2 - Limbah Domestik RSUD',
                'condition_notes' => 'Warna benar, sedikit berbau.',
                'status' => 'pending_kasi',
            ],
            [
                'fpps_number' => 'FPPS-2026-0003',
                'category_code' => 'LIMBAH-DOMESTIK',
                'sample_code' => 'SMP-2026-0004',
                'sample_label' => 'Titik 1 - Limbah Domestik Klinik',
                'condition_notes' => 'Warna benar.',
                'status' => 'in_testing',
            ],
            [
                'fpps_number' => 'FPPS-2026-0004',
                'category_code' => 'LIMBAH-NON-BM',
                'sample_code' => 'SMP-2026-0005',
                'sample_label' => 'Titik 1 - Limbah Tanpa Baku Mutu',
                'condition_notes' => 'Warna coklat, berbau.',
                'status' => 'revision',
            ],
            [
                'fpps_number' => 'FPPS-2026-0005',
                'category_code' => 'SUNGAI-K2',
                'sample_code' => 'SMP-2026-0006',
                'sample_label' => 'Titik 1 - Sungai Kelas 2',
                'condition_notes' => 'Warna benar, aliran lambat.',
                'status' => 'approved',
            ],
        ];

        foreach ($samples as $sample) {
            $request = $requests->get($sample['fpps_number']);
            $category = $categories->get($sample['category_code']);

            if (!$request || !$category) {
                continue;
            }

            Sample::updateOrCreate(
                ['sample_code' => $sample['sample_code']],
                [
                    'test_request_id' => $request->id,
                    'sample_category_id' => $category->id,
                    'sample_label' => $sample['sample_label'],
                    'condition_notes' => $sample['condition_notes'],
                    'status' => $sample['status'],
                ]
            );
        }
    }
}