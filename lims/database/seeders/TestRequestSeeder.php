<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TestRequest;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Carbon;

class TestRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::all()->keyBy('id');
        $admin = User::where('username', 'admin')->first();

        if (!$admin) {
            return;
        }

        $customerIds = $customers->keys()->toArray();

        $requests = [
            [
                'fpps_number' => 'FPPS-2026-0001',
                'lhu_number' => '001/LHU-KIM/LABKESMAS/I/2026',
                'customer_id' => $customerIds[array_rand($customerIds)],
                'request_date' => '2026-01-05',
                'delivery_type' => 'antar_sendiri',
                'sampling_date' => '2026-01-05',
                'total_samples' => 1,
                'total_tariff' => 0.00,
                'status' => 'approved',
                'source_system' => 'internal',
                'external_fpps_ref' => null,
                'notes' => 'Permohonan uji air minum dari pelanggan.',
                'created_by' => $admin->id,
                'approved_at' => '2026-01-12 10:30:00',
            ],
            [
                'fpps_number' => 'FPPS-2026-0002',
                'lhu_number' => '002/LHU-KIM/LABKESMAS/I/2026',
                'customer_id' => $customerIds[array_rand($customerIds)],
                'request_date' => '2026-01-10',
                'delivery_type' => 'sampling_lokasi',
                'sampling_date' => '2026-01-12',
                'total_samples' => 2,
                'total_tariff' => 0.00,
                'status' => 'pending_kasi',
                'source_system' => 'internal',
                'external_fpps_ref' => null,
                'notes' => 'Sampling lokasi ke RSUD.',
                'created_by' => $admin->id,
                'approved_at' => null,
            ],
            [
                'fpps_number' => 'FPPS-2026-0003',
                'lhu_number' => null,
                'customer_id' => $customerIds[array_rand($customerIds)],
                'request_date' => '2026-01-15',
                'delivery_type' => 'antar_sendiri',
                'sampling_date' => '2026-01-15',
                'total_samples' => 1,
                'total_tariff' => 0.00,
                'status' => 'in_testing',
                'source_system' => 'internal',
                'external_fpps_ref' => null,
                'notes' => 'Pengujian air limbah domestik.',
                'created_by' => $admin->id,
                'approved_at' => null,
            ],
            [
                'fpps_number' => 'FPPS-2026-0004',
                'lhu_number' => null,
                'customer_id' => $customerIds[array_rand($customerIds)],
                'request_date' => '2026-02-01',
                'delivery_type' => 'sampling_lokasi',
                'sampling_date' => '2026-02-03',
                'total_samples' => 1,
                'total_tariff' => 0.00,
                'status' => 'revision',
                'source_system' => 'internal',
                'external_fpps_ref' => null,
                'notes' => 'Hasil uji dikembalikan untuk revisi.',
                'created_by' => $admin->id,
                'approved_at' => null,
            ],
            [
                'fpps_number' => 'FPPS-2026-0005',
                'lhu_number' => '005/LHU-KIM/LABKESMAS/II/2026',
                'customer_id' => $customerIds[array_rand($customerIds)],
                'request_date' => '2026-02-10',
                'delivery_type' => 'antar_sendiri',
                'sampling_date' => '2026-02-10',
                'total_samples' => 1,
                'total_tariff' => 0.00,
                'status' => 'approved',
                'source_system' => 'internal',
                'external_fpps_ref' => null,
                'notes' => 'Uji air sungai kelas 2.',
                'created_by' => $admin->id,
                'approved_at' => '2026-02-20 14:15:00',
            ],
        ];

        foreach ($requests as $request) {
            TestRequest::updateOrCreate(
                ['fpps_number' => $request['fpps_number']],
                $request
            );
        }
    }
}