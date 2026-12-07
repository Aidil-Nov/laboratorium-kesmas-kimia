<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'RSUD Prof. Dr. Ester Jani Yudasentalana',
                'origin_type' => 'RSUD',
                'address' => 'Jl. Veteran, Kota Pontianak, Kalimantan Barat 78122',
                'phone' => '0561-733111',
                'external_ref_id' => null,
            ],
            [
                'name' => 'Puskesmas Pontianak Kota',
                'origin_type' => 'Puskesmas',
                'address' => 'Jl. Achmad Yani, Kota Pontianak, Kalimantan Barat',
                'phone' => '0561-732456',
                'external_ref_id' => null,
            ],
            [
                'name' => 'CV. Akuacita Mandiri',
                'origin_type' => 'PT/CV',
                'address' => 'Kubu Raya, Kalimantan Barat',
                'phone' => '0561-888123',
                'external_ref_id' => null,
            ],
            [
                'name' => 'Hotel Santika Pontianak',
                'origin_type' => 'Hotel',
                'address' => 'Jl. Jenderal Ahmad Yani, Kota Pontianak, Kalimantan Barat',
                'phone' => '0561-736777',
                'external_ref_id' => null,
            ],
            [
                'name' => 'Rumah Makan Sari Laut',
                'origin_type' => 'Rumah Makan',
                'address' => 'Jl. Cendana, Kota Pontianak, Kalimantan Barat',
                'phone' => '0561-731234',
                'external_ref_id' => null,
            ],
            [
                'name' => 'Klinik Budi Sehat',
                'origin_type' => 'Klinik',
                'address' => 'Jl. Gajah Mada, Kota Pontianak, Kalimantan Barat',
                'phone' => '0561-732999',
                'external_ref_id' => null,
            ],
            [
                'name' => 'PDAM Kota Pontianak',
                'origin_type' => 'PT/CV',
                'address' => 'Jl. Jenderal Sudirman, Kota Pontianak, Kalimantan Barat',
                'phone' => '0561-731555',
                'external_ref_id' => null,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['name' => $customer['name']],
                $customer
            );
        }
    }
}